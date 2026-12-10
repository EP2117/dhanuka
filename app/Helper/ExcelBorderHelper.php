<?php

namespace App\Helper;

use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Border;

class ExcelBorderHelper
{
    public static function applyBorders(AfterSheet $event): void
    {
        $sheet = $event->sheet->getDelegate();

        // Get the last used row and column
        $lastRow = $sheet->getHighestDataRow();
        $lastColumn = $sheet->getHighestDataColumn();

        // Avoid styling an empty sheet
        if ($lastRow < 1 || $lastColumn === 'A' && $lastRow === 1) {
            // Continue with the range if there is data in A1
        }

        //$range = "A1:{$lastColumn}{$lastRow}";
        // Add borders throughout the report area
        $range = 'A1:Z1000';

        // A1:O100 Borders for 100 rows and 15 columns
        // A1:J200 Borders for 200 rows and 10 columns
        // A1:Z500 Borders for 500 rows and 26 columns

        $sheet->getStyle($range)->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                ],
            ],
        ]);
    }
}