<?php

declare(strict_types=1);

namespace LaravelPlus\Toon\Converters;

use LaravelPlus\Toon\Contracts\FormatConverterInterface;
use LaravelPlus\Toon\Toon;

/**
 * Converter between TOON and CSV formats.
 */
final class CsvConverter implements FormatConverterInterface
{
    public function __construct(
        private readonly string $delimiter = ',',
        private readonly string $enclosure = '"',
        private readonly string $escape = '\\',
        private readonly bool $includeHeaders = true
    ) {
    }

    /**
     * Convert TOON to CSV.
     *
     * @param  string  $delimiter
     * @param  string  $enclosure
     * @param  string  $escape
     * @param  bool  $includeHeaders
     * @return string
     */
    public static function toCsv(
        string $toon,
        string $delimiter = ',',
        string $enclosure = '"',
        string $escape = '\\',
        bool $includeHeaders = true
    ): string {
        $converter = new self($delimiter, $enclosure, $escape, $includeHeaders);

        return $converter->toFormat($toon);
    }

    /**
     * Convert CSV to TOON.
     *
     * @param  string  $delimiter
     * @param  string  $enclosure
     * @param  string  $escape
     * @return string
     */
    public static function fromCsv(
        string $csv,
        string $delimiter = ',',
        string $enclosure = '"',
        string $escape = '\\'
    ): string {
        $converter = new self($delimiter, $enclosure, $escape);

        return $converter->fromFormat($csv);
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
                return self::arrayToCsv($firstValue, $this->delimiter, $this->enclosure, $this->escape, $this->includeHeaders);
            }
        }

        return self::arrayToCsv($data, $this->delimiter, $this->enclosure, $this->escape, $this->includeHeaders);
    }

    /**
     * Convert from the source format to TOON.
     */
    #[\Override]
    public function fromFormat(string $data): string
    {
        $array = self::csvToArray($data, $this->delimiter, $this->enclosure, $this->escape);

        return Toon::encode($array);
    }

    /**
     * Convert array to CSV.
     *
     * @param  array<mixed>  $data
     * @param  string  $delimiter
     * @param  string  $enclosure
     * @param  string  $escape
     * @param  bool  $includeHeaders
     * @return string
     */
    public static function arrayToCsv(
        array $data,
        string $delimiter = ',',
        string $enclosure = '"',
        string $escape = '\\',
        bool $includeHeaders = true
    ): string {
        if (empty($data)) {
            return '';
        }

        // Handle single-level arrays (list of rows)
        $rows = [];
        $headers = [];

        // If root is a numeric array, treat each item as a row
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
                $rows = array_map(fn ($item) => [$item], $data);
                if ($includeHeaders) {
                    $headers = ['value'];
                }
            }
        } else {
            // Associative array - convert to tabular format
            // If all values are arrays of the same structure, treat as tabular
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

        $output = fopen('php://temp', 'r+');

        if ($output === false) {
            throw new \RuntimeException('Failed to open temporary stream for CSV output');
        }

        // Write headers if needed
        if ($includeHeaders && ! empty($headers)) {
            fputcsv($output, $headers, $delimiter, $enclosure, $escape);
        }

        // Write rows
        foreach ($rows as $row) {
            // Convert any arrays in the row to JSON strings
            $csvRow = array_map(function ($value) {
                if (is_array($value)) {
                    return json_encode($value);
                }
                return $value;
            }, $row);
            fputcsv($output, $csvRow, $delimiter, $enclosure, $escape);
        }

        rewind($output);
        $csv = stream_get_contents($output);
        fclose($output);

        return $csv ?: '';
    }

    /**
     * Convert CSV to array.
     *
     * @param  string  $delimiter
     * @param  string  $enclosure
     * @param  string  $escape
     * @return array<mixed>
     */
    public static function csvToArray(
        string $csv,
        string $delimiter = ',',
        string $enclosure = '"',
        string $escape = '\\'
    ): array {
        if (trim($csv) === '') {
            return [];
        }

        $lines = explode("\n", str_replace(["\r\n", "\r"], "\n", $csv));
        $lines = array_filter($lines, fn ($line) => trim($line) !== '');

        if (empty($lines)) {
            return [];
        }

        $input = fopen('php://temp', 'r+');

        if ($input === false) {
            throw new \RuntimeException('Failed to open temporary stream for CSV input');
        }

        fwrite($input, $csv);
        rewind($input);

        $rows = [];
        $headers = null;
        $allRows = [];

        while (($row = fgetcsv($input, 0, $delimiter, $enclosure, $escape)) !== false) {
            $allRows[] = $row;
        }

        fclose($input);

        if (empty($allRows)) {
            return [];
        }

        // Check if first row looks like headers (all strings, not numeric)
        $firstRow = $allRows[0];
        $hasHeaders = true;
        foreach ($firstRow as $cell) {
            if (is_numeric(trim($cell))) {
                $hasHeaders = false;
                break;
            }
        }

        if ($hasHeaders && count($allRows) > 1) {
            $headers = $firstRow;
            $dataRows = array_slice($allRows, 1);
        } else {
            // No headers detected, treat all rows as data
            $dataRows = $allRows;
        }

        // Combine headers with values or return as numeric array
        foreach ($dataRows as $row) {
            if ($headers !== null && count($headers) === count($row)) {
                $rows[] = array_combine($headers, $row);
            } else {
                // No headers or mismatch - use numeric keys
                $rows[] = $row;
            }
        }

        return $rows;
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

