<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;

class TeamsExport implements FromArray, WithStyles, WithColumnWidths
{
    /**
    * @return \Illuminate\Support\Collection
    */

    protected $teams;

    public function __construct($teams)
    {
        $this->teams = $teams;
    }

    public function array(): array
    {
        $rows = [];
        $rowNum = 1;

        foreach ($this->teams as $i => $team) {

            // ===== JUDUL =====
            $rows[] = [
                ($i+1).'. DATA TIM '.strtoupper($team->name), '', '', '', '', ''
            ];
            $rowNum++;

            // ===== INFO TIM =====
            $rows[] = ['Nama Tim', ':', strtoupper($team->name), '', '', ''];
            $rows[] = ['Asal Daerah', ':', $team->asal_daerah, '', '', ''];
            $rows[] = ['Penanggung Jawab', ':', $team->user->name ?? '-', '', '', ''];
            $rowNum += 3;

            // ===== STAFF HEADER =====
            $rows[] = ['Daftar Staff', 'No', 'Nama Staf', '', '', 'Jabatan'];
            $staffStart = $rowNum;
            $rowNum++;

            foreach ($team->staffs as $idx => $staff) {
                $rows[] = ['', $idx+1, $staff->name, '', '', $staff->position];
                $rowNum++;
            }

            if ($team->staffs->count() === 0) {
                $rows[] = ['', '-', 'Tidak ada data staff', '', '', ''];
                $rowNum++;
            }

            $staffEnd = $rowNum - 1;

            // ===== PEMAIN HEADER =====
            $rows[] = ['Daftar Pemain', 'No', 'Nama Pemain', '', 'NIK', ''];
            $playerStart = $rowNum;
            $rowNum++;

            foreach ($team->players as $idx => $player) {
                $rows[] = [
                    '',
                    $idx+1,
                    $player->name,
                    '',
                    $player->nik ?? '-',
                    ''
                ];
                $rowNum++;
            }

            if ($team->players->count() === 0) {
                $rows[] = ['', '-', 'Tidak ada data pemain', '', '-', ''];
                $rowNum++;
            }

            // Spasi antar tim
            $rows[] = ['', '', '', '', '', ''];
            $rowNum++;
        }

        return $rows;
    }

    public function styles(Worksheet $sheet)
    {
        $highestRow = $sheet->getHighestRow();

        // Border ALL
        $sheet->getStyle("A1:F{$highestRow}")
            ->getBorders()->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);

        // Loop cari judul & header buat fill green + merge
        for ($r = 1; $r <= $highestRow; $r++) {
            $val = $sheet->getCell("A{$r}")->getValue();

            // Judul DATA TIM
            if (str_contains((string)$val, 'DATA TIM')) {
                $sheet->mergeCells("A{$r}:F{$r}");
                $sheet->getStyle("A{$r}:F{$r}")->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('E2EFDA');
                $sheet->getStyle("A{$r}:F{$r}")->getFont()->setBold(true);
            }

            // Header Staff & Pemain
            if ($val === 'Daftar Staff' || $val === 'Daftar Pemain') {
                $sheet->getStyle("A{$r}:F{$r}")->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('E2EFDA');
                $sheet->getStyle("A{$r}:F{$r}")->getFont()->setBold(true);

                // Merge label kiri (A)
                // nanti bisa di-refine kalau mau auto sampai bawah
            }
        }

        // Merge kolom Nama Staf & Nama Pemain (C:D)
        $sheet->mergeCells("C1:D{$highestRow}");

        return [];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 22, // Label kiri
            'B' => 6,  // No / :
            'C' => 28, // Nama
            'D' => 10, // Merge helper
            'E' => 22, // NIK
            'F' => 18, // Jabatan
        ];
    }

    // public function collection()
    // {
        
    // }
}
