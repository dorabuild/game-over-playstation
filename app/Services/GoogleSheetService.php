<?php

namespace App\Services;

use Google\Client;
use Google\Service\Sheets;
use Google\Service\Sheets\ValueRange;

class GoogleSheetService
{
    protected string $spreadsheetId;
    protected Sheets $service;

    public function __construct()
    {
        $this->spreadsheetId = env('GOOGLE_SHEET_ID');

        $client = new Client();
        $client->setApplicationName('Billing PS');
        $client->setScopes([Sheets::SPREADSHEETS]);
        $client->setAuthConfig(env('GOOGLE_SERVICE_ACCOUNT_JSON_LOCATION'));
        $client->setAccessType('offline');

        $this->service = new Sheets($client);
    }

    public function getRows(string $sheetName): array
    {
        $range = $sheetName . '!A:Z';

        $response = $this->service->spreadsheets_values->get(
            $this->spreadsheetId,
            $range
        );

        $rows = $response->getValues();

        if (empty($rows)) {
            return [];
        }

        $header = $rows[0];
        $data = array_slice($rows, 1);

        return array_map(function ($row) use ($header) {
            $item = [];

            foreach ($header as $index => $key) {
                $item[$key] = $row[$index] ?? null;
            }

            return $item;
        }, $data);
    }

    public function appendRow(string $sheetName, array $values): void
    {
        $range = $sheetName . '!A:Z';

        $body = new ValueRange([
            'values' => [$values],
        ]);

        $this->service->spreadsheets_values->append(
            $this->spreadsheetId,
            $range,
            $body,
            [
                'valueInputOption' => 'USER_ENTERED',
            ]
        );
    }

    public function updateRowByKey($sheetName, $keyColumn, $keyValue, $newData)
    {
        $range = $sheetName . '!A:Z';

        $response = $this->service->spreadsheets_values->get($this->spreadsheetId, $range);
        $values = $response->getValues();

        if (empty($values)) {
            return false;
        }

        $headers = $values[0];

        $keyIndex = array_search($keyColumn, $headers);

        if ($keyIndex === false) {
            return false;
        }

        foreach ($values as $index => $row) {
            if ($index === 0) {
                continue;
            }

            $rowKeyValue = $row[$keyIndex] ?? null;

            if ($rowKeyValue == $keyValue) {
                $rowAssoc = [];

                foreach ($headers as $headerIndex => $headerName) {
                    $rowAssoc[$headerName] = $row[$headerIndex] ?? '';
                }

                $mergedData = array_merge($rowAssoc, $newData);

                $updatedRow = [];

                foreach ($headers as $headerName) {
                    $updatedRow[] = $mergedData[$headerName] ?? '';
                }

                $rowNumber = $index + 1;
                $updateRange = $sheetName . '!A' . $rowNumber . ':Z' . $rowNumber;

                $body = new \Google\Service\Sheets\ValueRange([
                    'values' => [$updatedRow]
                ]);

                $params = [
                    'valueInputOption' => 'USER_ENTERED'
                ];

                $this->service->spreadsheets_values->update(
                    $this->spreadsheetId,
                    $updateRange,
                    $body,
                    $params
                );

                return true;
            }
        }

        return false;
    }

    public function deleteRowByKey(string $sheetName, string $keyColumn, string $keyValue): bool
    {
        $range = $sheetName . '!A:Z';

        $response = $this->service->spreadsheets_values->get(
            $this->spreadsheetId,
            $range
        );

        $rows = $response->getValues();

        if (empty($rows)) {
            return false;
        }

        $header = $rows[0];
        $keyIndex = array_search($keyColumn, $header);

        if ($keyIndex === false) {
            return false;
        }

        foreach ($rows as $index => $row) {
            if ($index === 0) {
                continue;
            }

            if (($row[$keyIndex] ?? null) === $keyValue) {
                $rowNumber = $index + 1;

                $sheetId = $this->getSheetIdByName($sheetName);

                if ($sheetId === null) {
                    return false;
                }

                $requests = [
                    new \Google\Service\Sheets\Request([
                        'deleteDimension' => [
                            'range' => [
                                'sheetId' => $sheetId,
                                'dimension' => 'ROWS',
                                'startIndex' => $rowNumber - 1,
                                'endIndex' => $rowNumber,
                            ],
                        ],
                    ]),
                ];

                $batchUpdateRequest = new \Google\Service\Sheets\BatchUpdateSpreadsheetRequest([
                    'requests' => $requests,
                ]);

                $this->service->spreadsheets->batchUpdate(
                    $this->spreadsheetId,
                    $batchUpdateRequest
                );

                return true;
            }
        }

        return false;
    }

    private function getSheetIdByName(string $sheetName): ?int
    {
        $spreadsheet = $this->service->spreadsheets->get($this->spreadsheetId);

        foreach ($spreadsheet->getSheets() as $sheet) {
            if ($sheet->getProperties()->getTitle() === $sheetName) {
                return $sheet->getProperties()->getSheetId();
            }
        }

        return null;
    }
}
