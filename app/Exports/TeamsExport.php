<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class TeamsExport extends DefaultValueBinder implements FromArray, WithStyles, WithColumnWidths, WithCustomValueBinder
{
    protected $teams;

    public function __construct($teams)
    {
        $this->teams = $teams;
    }

    public function bindValue(Cell $cell, mixed $value): bool
    {
        // Tetap menjaga NIK agar tidak menjadi format scientific
        if (is_numeric($value) && strlen((string)$value) > 10) {
            $cell->setValueExplicit($value, DataType::TYPE_STRING);
            return true;
        }

        return parent::bindValue($cell, $value);
    }

    public function array(): array
    {
        $rows = [];

        foreach ($this->teams as $i => $team) {
            // JUDUL
            $rows[] = [($i + 1) . '. DATA TIM ' . strtoupper($team->name), '', '', '', '', ''];
            
            // INFO TIM
            $rows[] = ['Nama Tim', ':', strtoupper($team->name), '', '', ''];
            $rows[] = ['Asal Daerah', ':', $team->asal_daerah, '', '', ''];
            $rows[] = ['Penanggung Jawab', ':', $team->user->name ?? '-', '', '', ''];
            
            // STAFF HEADER (Kolom F adalah Jabatan)
            $rows[] = ['Daftar Staff', 'No', 'Nama Staf', '', '', 'Jabatan'];
            
            if ($team->staffs->count() > 0) {
                foreach ($team->staffs as $idx => $staff) {
                    $rows[] = ['', $idx + 1, $staff->name, '', '', $staff->position];
                }
            } else {
                $rows[] = ['', '-', 'Tidak ada data staff', '', '', ''];
            }

            // PEMAIN HEADER (Kolom E adalah NIK, Kolom F adalah No. Punggung)
            $rows[] = ['Daftar Pemain', 'No', 'Nama Pemain', '', 'NIK', 'No. Punggung'];
            
            if ($team->players->count() > 0) {
                foreach ($team->players as $idx => $player) {
                    $rows[] = [
                        '', 
                        $idx + 1, 
                        $player->name, 
                        '', 
                        $player->nik ? (string)$player->nik : '-', 
                        $player->back_number ?? '-' // Menambahkan field back_number
                    ];
                }
            } else {
                $rows[] = ['', '-', 'Tidak ada data pemain', '', '-', '-'];
            }

            // Spasi antar tim
            $rows[] = ['', '', '', '', '', ''];
        }

        return $rows;
    }

    public function styles(Worksheet $sheet): ?array
    {
        $highestRow = $sheet->getHighestRow();
        $sheet->setShowGridlines(false);

        // Border Global
        $sheet->getStyle("A1:F{$highestRow}")->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
        $sheet->getStyle("A1:F{$highestRow}")->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

        for ($r = 1; $r <= $highestRow; $r++) {
            $val = (string)$sheet->getCell("A{$r}")->getValue();

            // Style DATA TIM
            if (str_contains($val, 'DATA TIM')) {
                $sheet->mergeCells("A{$r}:F{$r}");
                $this->applyHeaderStyle($sheet, $r);
            }

            // Style Header Tabel (Staff / Pemain)
            if ($val === 'Daftar Staff' || $val === 'Daftar Pemain') {
                $this->applyHeaderStyle($sheet, $r);
                $sheet->mergeCells("C{$r}:D{$r}"); 
            }

            // Merge Nama untuk isi tabel
            $colB = $sheet->getCell("B{$r}")->getValue();
            if (empty($val) && !empty($colB) && $colB !== ':') {
                $sheet->mergeCells("C{$r}:D{$r}");
                // Tengahkan teks untuk No. Punggung dan NIK agar rapi
                $sheet->getStyle("B{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("E{$r}:F{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            }
        }

        return [];
    }

    private function applyHeaderStyle($sheet, $row)
    {
        $sheet->getStyle("A{$row}:F{$row}")->getFont()->setBold(true);
        $sheet->getStyle("A{$row}:F{$row}")->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setRGB('E2EFDA');
        $sheet->getStyle("A{$row}:F{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    }

    public function columnWidths(): array
    {
        return [
            'A' => 20,
            'B' => 5,
            'C' => 15,
            'D' => 15, 
            'E' => 25, 
            'F' => 15, // Lebar kolom No. Punggung / Jabatan
        ];
    }
}