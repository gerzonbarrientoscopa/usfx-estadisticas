<?php

declare(strict_types=1);

namespace app\components;

final class ReportTableBuilder
{
    /**
     * @param array<int, array<string|int, mixed>> $rows
     * @return array{headers: array<int, string>, rows: array<int, array<int, mixed>>, totals: array<int, mixed>}
     */
    public static function build(array $rows, bool $sampleColumns): array
    {
        if ($rows === []) {
            return ['headers' => [], 'rows' => [], 'totals' => []];
        }

        $columns = array_keys($rows[0]);
        $indexes = $sampleColumns
            ? array_values(array_filter(
                array_keys($columns),
                static fn (int $index): bool => $index === 0 || ($index >= 4 && ($index - 4) % 3 === 0),
            ))
            : array_keys($columns);

        $headers = [];
        foreach ($indexes as $index) {
            $headers[] = (string) $columns[$index];
        }

        $resultRows = [];
        $totals = array_fill(0, count($indexes), 0.0);
        foreach ($rows as $row) {
            $values = array_values($row);
            $displayRow = [];
            foreach ($indexes as $position => $index) {
                $value = $values[$index] ?? '';
                $displayRow[] = $value;
                if ($position > 0 && is_numeric($value)) {
                    $totals[$position] += (float) $value;
                }
            }
            $resultRows[] = $displayRow;
        }

        if ($totals !== []) {
            $totals[0] = 'Total';
        }

        return [
            'headers' => $headers,
            'rows' => $resultRows,
            'totals' => $totals,
        ];
    }
}
