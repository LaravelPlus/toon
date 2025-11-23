<?php

declare(strict_types=1);

namespace LaravelPlus\Toon\Converters;

use LaravelPlus\Toon\Contracts\FormatConverterInterface;
use LaravelPlus\Toon\Toon;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx as XlsxWriter;

/**
 * Converter between TOON and XLSX formats.
 */
final class XlsxConverter implements FormatConverterInterface
{
    public function __construct(
        private readonly bool $includeHeaders = true,
        private readonly string $sheetName = 'Sheet1'
    ) {
    }

    /**
     * Convert TOON to XLSX.
     *
     * @param  bool  $includeHeaders
     * @param  string  $sheetName
     * @return string Path to temporary file or base64 encoded string
     */
    public static function toXlsx(
        string $toon,
        bool $includeHeaders = true,
        string $sheetName = 'Sheet1'
    ): string {
        $converter = new self($includeHeaders, $sheetName);

        return $converter->toFormat($toon);
    }

    /**
     * Convert XLSX to TOON.
     *
     * @param  string  $sheetName
     * @return string
     */
    public static function fromXlsx(
        string $xlsxPath,
        ?string $sheetName = null
    ): string {
        $converter = new self();

        return $converter->fromFormat($xlsxPath, $sheetName);
    }

    /**
     * Convert TOON to the target format.
     */
    #[\Override]
    public function toFormat(string $toon): string
    {
        $data = Toon::decode($toon);

        // If data has a single key with a tabular array, extract it
        if (count($data) === 1) {
            $firstKey = array_key_first($data);
            $firstValue = $data[$firstKey];
            
            // If the value is a numeric array of arrays (tabular data), use it directly
            if (is_array($firstValue) && self::isNumericArray($firstValue) && !empty($firstValue) && is_array($firstValue[0])) {
                return self::arrayToXlsx($firstValue, $this->includeHeaders, $firstKey);
            }
        }

        return self::arrayToXlsx($data, $this->includeHeaders, $this->sheetName);
    }

    /**
     * Convert from the source format to TOON.
     */
    #[\Override]
    public function fromFormat(string $data, ?string $sheetName = null): string
    {
        $array = self::xlsxToArray($data, $sheetName);
        
        // If array is numeric (list of rows), wrap it to match Toon::encode behavior
        // Otherwise, Toon::encode will handle it
        if (self::isNumericArray($array) && !empty($array)) {
            $array = ['data' => $array];
        }

        return Toon::encode($array);
    }

    /**
     * Convert array to XLSX file (returns base64 encoded string).
     *
     * @param  array<mixed>  $data
     * @param  bool  $includeHeaders
     * @param  string  $sheetName
     * @return string Base64 encoded XLSX content
     */
    public static function arrayToXlsx(
        array $data,
        bool $includeHeaders = true,
        string $sheetName = 'Sheet1'
    ): string {
        if (empty($data)) {
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            $sheet->setTitle($sheetName);

            $writer = new XlsxWriter($spreadsheet);
            $tempFile = tmpfile();
            $tempPath = stream_get_meta_data($tempFile)['uri'];
            fclose($tempFile);

            $writer->save($tempPath);
            $content = file_get_contents($tempPath);
            unlink($tempPath);

            return base64_encode($content ?: '');
        }

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle($sheetName);

        $rows = [];
        $headers = [];

        // Handle single-level arrays (list of rows)
        if (self::isNumericArray($data)) {
            // Check if items are arrays (tabular data)
            if (! empty($data) && is_array($data[0])) {
                // Extract headers from first row
                if ($includeHeaders && ! empty($data)) {
                    $headers = array_keys($data[0]);
                }

                foreach ($data as $row) {
                    $rows[] = array_values($row);
                }
            } else {
                // Simple list - single column
                $rows = array_map(fn ($item) => [(string) $item], $data);
                if ($includeHeaders) {
                    $headers = ['value'];
                }
            }
        } else {
            // Associative array - convert to tabular format
            $allArrays = true;
            $firstArrayKeys = null;

            foreach ($data as $key => $value) {
                if (! is_array($value)) {
                    $allArrays = false;
                    break;
                }

                if ($firstArrayKeys === null) {
                    $firstArrayKeys = array_keys($value);
                } elseif (array_keys($value) !== $firstArrayKeys) {
                    $allArrays = false;
                    break;
                }
            }

            if ($allArrays && $firstArrayKeys !== null) {
                // All values are arrays with same structure - treat as tabular
                if ($includeHeaders) {
                    $headers = $firstArrayKeys;
                }

                foreach ($data as $row) {
                    $rows[] = array_values($row);
                }
            } else {
                // Mixed structure - flatten to key-value pairs
                $rows = [];
                if ($includeHeaders) {
                    $headers = ['key', 'value'];
                }

                foreach ($data as $key => $value) {
                    if (is_array($value)) {
                        $value = json_encode($value);
                    }
                    $rows[] = [(string) $key, (string) $value];
                }
            }
        }

        $rowIndex = 1;

        // Write headers if needed
        if ($includeHeaders && ! empty($headers)) {
            $columnIndex = 1;
            foreach ($headers as $header) {
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($columnIndex);
                $sheet->setCellValue($columnLetter.$rowIndex, $header);
                $columnIndex++;
            }
            $rowIndex++;
        }

        // Write rows
        foreach ($rows as $row) {
            $columnIndex = 1;
            foreach ($row as $cellValue) {
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($columnIndex);
                // Convert arrays to JSON strings to avoid binding errors
                if (is_array($cellValue)) {
                    $cellValue = json_encode($cellValue);
                }
                $sheet->setCellValue($columnLetter.$rowIndex, $cellValue);
                $columnIndex++;
            }
            $rowIndex++;
        }

        $writer = new XlsxWriter($spreadsheet);
        $tempFile = tmpfile();
        $tempPath = stream_get_meta_data($tempFile)['uri'];
        fclose($tempFile);

        $writer->save($tempPath);
        $content = file_get_contents($tempPath);
        unlink($tempPath);

        return base64_encode($content ?: '');
    }

    /**
     * Convert XLSX file to array.
     *
     * @param  string  $xlsxPath Path to XLSX file or base64 encoded content
     * @param  string|null  $sheetName Optional sheet name to read
     * @return array<mixed>
     */
    public static function xlsxToArray(
        string $xlsxPath,
        ?string $sheetName = null
    ): array {
        // Check if input is base64 encoded
        $isBase64 = ! file_exists($xlsxPath) && base64_decode($xlsxPath, true) !== false;

        if ($isBase64) {
            $content = base64_decode($xlsxPath, true);
            if ($content === false) {
                throw new \InvalidArgumentException('Invalid base64 encoded XLSX content');
            }

            $tempFile = tmpfile();
            $tempPath = stream_get_meta_data($tempFile)['uri'];
            file_put_contents($tempPath, $content);
            $xlsxPath = $tempPath;
            $shouldCleanup = true;
        } else {
            if (! file_exists($xlsxPath)) {
                throw new \InvalidArgumentException("XLSX file not found: {$xlsxPath}");
            }
            $shouldCleanup = false;
        }

        try {
            $spreadsheet = IOFactory::load($xlsxPath);
            $sheet = $sheetName !== null ? $spreadsheet->getSheetByName($sheetName) : $spreadsheet->getActiveSheet();

            if ($sheet === null) {
                throw new \InvalidArgumentException("Sheet '{$sheetName}' not found in XLSX file");
            }

            $rows = [];
            $headers = null;
            $firstRow = true;

            foreach ($sheet->getRowIterator() as $row) {
                $cellIterator = $row->getCellIterator();
                $cellIterator->setIterateOnlyExistingCells(false);

                $rowData = [];
                foreach ($cellIterator as $cell) {
                    $rowData[] = $cell->getFormattedValue();
                }

                // Skip empty rows
                if (empty(array_filter($rowData, fn ($value) => trim((string) $value) !== ''))) {
                    continue;
                }

                if ($firstRow) {
                    // Try to detect if first row is headers
                    $headers = $rowData;
                    $firstRow = false;
                    continue;
                }

                // Combine headers with values
                if ($headers !== null && count($headers) === count($rowData)) {
                    $rows[] = array_combine($headers, $rowData);
                } else {
                    // No headers or mismatch - use numeric keys
                    $rows[] = $rowData;
                }
            }

            // If we have headers but no data rows, return empty array
            if (empty($rows) && $headers !== null) {
                return [];
            }

            // Return rows directly - wrapping is done in fromFormat when converting to toon
            return $rows;
        } finally {
            if ($shouldCleanup && isset($tempPath)) {
                @unlink($tempPath);
            }
        }
    }

    /**
     * Check if array is numeric (indexed).
     *
     * @param  array<mixed>  $array
     */
    private static function isNumericArray(array $array): bool
    {
        if (empty($array)) {
            return false;
        }

        return array_keys($array) === range(0, count($array) - 1);
    }
}

