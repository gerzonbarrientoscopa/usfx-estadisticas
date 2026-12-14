<?php

declare(strict_types=1);

namespace app\components;

use RuntimeException;

final class ReportCsvExporter
{
    /**
     * @param array<int, array<string, mixed>> $rows
     * @param array<int, array{0: string, 1: string}> $columns
     */
    public static function build(array $rows, array $columns): string
    {
        $output = fopen('php://temp', 'w+');
        if ($output === false) {
            throw new RuntimeException('No se pudo preparar el archivo CSV.');
        }

        fwrite($output, "\xEF\xBB\xBF");
        fputcsv($output, ['N.º', ...array_column($columns, 0)], ',', '"', '');
        foreach ($rows as $index => $row) {
            $values = [(string) ($index + 1)];
            foreach ($columns as [, $field]) {
                $value = $row[$field] ?? '';
                $cell = is_scalar($value) ? (string) $value : '';
                if (!is_numeric($cell) && preg_match('/\A\s*[=+\-@]/', $cell)) {
                    $cell = "'" . $cell;
                }
                $values[] = $cell;
            }
            fputcsv($output, $values, ',', '"', '');
        }

        rewind($output);
        $csv = stream_get_contents($output);
        fclose($output);
        if (!is_string($csv)) {
            throw new RuntimeException('No se pudo leer el archivo CSV.');
        }
        return $csv;
    }
}
