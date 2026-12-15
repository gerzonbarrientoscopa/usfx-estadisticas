<?php

declare(strict_types=1);

namespace app\components;

use Dompdf\Dompdf;
use Dompdf\Options;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use RuntimeException;

final class CourseReportFileExporter
{
    /**
     * @param array<string, string> $metadata
     * @param array<int, array{0: string, 1: string}> $columns
     * @param array<int, array<string, mixed>> $rows
     */
    public static function buildPdf(
        string $title,
        array $metadata,
        array $columns,
        array $rows,
    ): string {
        $html = '<!doctype html><html lang="es"><head><meta charset="UTF-8">'
            . '<style>'
            . '@page { margin: 18mm 10mm; }'
            . 'body { font-family: "DejaVu Sans", sans-serif; font-size: 8px; color: #222; }'
            . 'h1 { font-size: 12px; text-align: center; margin: 0 0 5px; }'
            . 'h2 { font-size: 10px; text-align: center; margin: 0 0 12px; }'
            . '.metadata { margin-bottom: 10px; }'
            . '.metadata div { margin: 2px 0; }'
            . 'table { width: 100%; border-collapse: collapse; table-layout: fixed; }'
            . 'thead { display: table-header-group; }'
            . 'th, td { border: 0.5px solid #777; padding: 3px; overflow-wrap: anywhere; }'
            . 'th { background: #e3e7ec; font-size: 6px; text-align: center; }'
            . 'td { font-size: 6px; }'
            . 'tr { page-break-inside: avoid; }'
            . '</style></head><body>';
        $html .= '<h1>' . self::escape('Universidad Mayor Real y Pontificia de San Francisco Xavier de Chuquisaca') . '</h1>';
        $html .= '<h2>' . self::escape($title) . '</h2><div class="metadata">';
        foreach ($metadata as $label => $value) {
            $html .= '<div><strong>' . self::escape($label) . ':</strong> '
                . self::escape($value) . '</div>';
        }
        $html .= '</div><table><thead><tr><th>N.º</th>';
        foreach ($columns as [$label]) {
            $html .= '<th>' . self::escape($label) . '</th>';
        }
        $html .= '</tr></thead><tbody>';
        foreach ($rows as $rowIndex => $row) {
            $html .= '<tr><td>' . (string) ($rowIndex + 1) . '</td>';
            foreach ($columns as [, $field]) {
                $html .= '<td>' . self::escape(self::stringValue($row[$field] ?? '')) . '</td>';
            }
            $html .= '</tr>';
        }
        $html .= '</tbody></table></body></html>';

        $options = new Options();
        $options->set('defaultFont', 'DejaVu Sans');
        $options->set('isRemoteEnabled', false);
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper('letter', 'landscape');
        $dompdf->render();
        return $dompdf->output();
    }

    /**
     * @param array<string, string> $metadata
     * @param array<int, array{0: string, 1: string}> $columns
     * @param array<int, array<string, mixed>> $rows
     */
    public static function buildXlsx(
        string $title,
        array $metadata,
        array $columns,
        array $rows,
    ): string {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Reporte');
        $sheet->setCellValue('A1', 'Universidad Mayor Real y Pontificia de San Francisco Xavier de Chuquisaca');
        $sheet->setCellValue('A2', $title);
        $metadataRow = 3;
        foreach ($metadata as $label => $value) {
            self::setCell($sheet, 'A' . $metadataRow, $label . ':');
            self::setCell($sheet, 'B' . $metadataRow, $value);
            $metadataRow++;
        }

        $headerRow = $metadataRow + 1;
        $headings = ['N.º', ...array_column($columns, 0)];
        foreach ($headings as $index => $heading) {
            $coordinate = $sheet->getCell([$index + 1, $headerRow])->getCoordinate();
            self::setCell($sheet, $coordinate, $heading);
        }

        foreach ($rows as $rowIndex => $row) {
            $excelRow = $headerRow + $rowIndex + 1;
            self::setCell($sheet, 'A' . $excelRow, $rowIndex + 1);
            foreach ($columns as $columnIndex => [, $field]) {
                $coordinate = $sheet->getCell([$columnIndex + 2, $excelRow])->getCoordinate();
                self::setCell($sheet, $coordinate, $row[$field] ?? '');
            }
        }

        $lastColumn = $sheet->getCell([count($headings), $headerRow])->getColumn();
        $lastRow = max($headerRow, $headerRow + count($rows));
        $sheet->getStyle('A1:A2')->getFont()->setBold(true);
        $sheet->getStyle('A1')->getFont()->setSize(14);
        $sheet->getStyle('A2')->getFont()->setSize(12);
        $sheet->getStyle('A' . $headerRow . ':' . $lastColumn . $headerRow)
            ->getFont()->setBold(true);
        $sheet->getStyle('A' . $headerRow . ':' . $lastColumn . $headerRow)
            ->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFD9E2F3');
        $sheet->freezePane('A' . ($headerRow + 1));
        $sheet->setAutoFilter('A' . $headerRow . ':' . $lastColumn . $lastRow);
        foreach (range(1, count($headings)) as $columnNumber) {
            $sheet->getColumnDimensionByColumn($columnNumber)->setAutoSize(true);
        }
        $spreadsheet->getProperties()
            ->setCreator('Portal de Estadísticas USFX')
            ->setTitle($title);

        $stream = fopen('php://temp', 'w+b');
        if ($stream === false) {
            throw new RuntimeException('No se pudo preparar el archivo Excel.');
        }

        try {
            (new Xlsx($spreadsheet))->save($stream);
            rewind($stream);
            $content = stream_get_contents($stream);
        } finally {
            fclose($stream);
            $spreadsheet->disconnectWorksheets();
        }

        if (!is_string($content)) {
            throw new RuntimeException('No se pudo leer el archivo Excel generado.');
        }
        return $content;
    }

    private static function setCell(
        \PhpOffice\PhpSpreadsheet\Worksheet\Worksheet $sheet,
        string $coordinate,
        mixed $value,
    ): void {
        if (is_int($value) || is_float($value)) {
            $sheet->setCellValueExplicit($coordinate, $value, DataType::TYPE_NUMERIC);
            return;
        }
        $sheet->setCellValueExplicit($coordinate, self::stringValue($value), DataType::TYPE_STRING);
    }

    private static function stringValue(mixed $value): string
    {
        return is_scalar($value) ? (string) $value : '';
    }

    private static function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}
