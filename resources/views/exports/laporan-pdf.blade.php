<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Laporan Tim Soekarno Cup</title>
    <link rel="icon" href="/favicon.ico" sizes="any">
    <style>
        @page {
            margin: 1.5cm;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11px;
            margin: 0;
            padding: 0;
        }

        .team-container {
            /* Memaksa setiap tim ganti halaman */
            page-break-before: always;
        }

        /* Hilangkan ganti halaman untuk tim pertama agar tidak ada halaman kosong di awal */
        .team-container:first-child {
            page-break-before: avoid;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            border: 1px solid #000;
            /* table-layout: auto agar kolom bisa menciut sesuai isi */
            table-layout: auto;
        }

        th,
        td {
            border: 1px solid #000 !important;
            padding: 4px 6px;
            vertical-align: middle;
        }

        .header-green {
            background-color: #e2efda !important;
            font-weight: bold;
        }

        .text-center {
            text-align: center;
        }

        .font-bold {
            font-weight: bold;
        }

        /* Trik agar kolom selebar karakter */
        .shrink-col {
            width: 1%;
            white-space: nowrap;
        }

        /* Kolom kategori sebelah kiri */
        .side-label {
            width: 100px;
        }
    </style>
</head>

<body>
    @foreach ($teams as $index => $team)
        <div class="team-container">
            <table>
                {{-- JUDUL DATA TIM --}}
                <tr class="header-green">
                    <td colspan="5" class="font-bold">
                        {{ $index + 1 }}. DATA TIM {{ strtoupper($team->name) }}
                    </td>
                </tr>

                {{-- INFO TIM --}}
                <tr>
                    <td class="font-bold side-label">Nama Tim</td>
                    <td class="text-center shrink-col">:</td>
                    <td colspan="3" class="font-bold">{{ strtoupper($team->name) }}</td>
                </tr>
                <tr>
                    <td class="font-bold side-label">Asal Daerah</td>
                    <td class="text-center shrink-col">:</td>
                    <td colspan="3">{{ $team->asal_daerah }}</td>
                </tr>
                <tr>
                    <td class="font-bold side-label">Penanggung Jawab</td>
                    <td class="text-center shrink-col">:</td>
                    <td colspan="3">{{ $team->user->name ?? '-' }}</td>
                </tr>

                {{-- DAFTAR STAFF --}}
                <tr class="header-green text-center">
                    <td rowspan="{{ count($team->staffs) + 1 }}" class="font-bold" style="text-align: left;">Daftar
                        Staff</td>
                    <td class="font-bold shrink-col">No</td>
                    <td class="font-bold">Nama Staf</td>
                    <td class="font-bold" colspan="2">Jabatan</td>
                </tr>
                @forelse ($team->staffs as $sIdx => $staff)
                    <tr>
                        <td class="text-center shrink-col">{{ $sIdx + 1 }}</td>
                        <td>{{ $staff->name }}</td>
                        <td colspan="2">{{ $staff->position }}</td>
                    </tr>
                @empty
                    <tr>
                        <td class="text-center shrink-col">-</td>
                        <td colspan="3" class="text-center">Tidak ada data staff</td>
                    </tr>
                @endforelse

                {{-- DAFTAR PEMAIN --}}
                <tr class="header-green text-center">
                    <td rowspan="{{ count($team->players) + 1 }}" class="font-bold" style="text-align: left;">Daftar
                        Pemain</td>
                    <td class="font-bold shrink-col">No</td>
                    <td class="font-bold">Nama Pemain</td>
                    <td class="font-bold">NIK</td>
                    <td class="font-bold">No. Punggung</td>
                </tr>
                @forelse ($team->players as $pIdx => $player)
                    <tr>
                        <td class="text-center shrink-col">{{ $pIdx + 1 }}</td>
                        <td>{{ $player->name }}</td>
                        <td style="width: 140px;">{{ $player->nik ?? '-' }}</td>
                        <td class="text-center" style="width: 70px;">{{ $player->back_number ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td class="text-center shrink-col">-</td>
                        <td colspan="3" class="text-center">Tidak ada data pemain</td>
                    </tr>
                @endforelse
            </table>
        </div>
    @endforeach
</body>

</html>
