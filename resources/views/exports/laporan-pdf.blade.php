<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <style>
        @page {
            margin: 1cm;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            margin-bottom: 14px;
            border: 1px solid #000;
            page-break-inside: avoid;
        }

        th,
        td {
            border: 1px solid #000 !important;
            padding: 4px 6px;
            vertical-align: middle;
            word-break: break-word;
        }

        .header-green {
            background-color: #e2efda !important;
            font-weight: bold;
        }

        .text-center {
            text-align: center;
        }

        .text-left {
            text-align: left;
        }

        .font-bold {
            font-weight: bold;
        }

        tr {
            page-break-inside: avoid !important;
        }
    </style>
</head>

<body>

    @foreach ($teams as $index => $team)
        <table>
            <colgroup>
                <col style="width: 140px;">
                <col style="width: 12px;">
                <col>
                <col style="width: 60px;">
                <col>
                <col>
            </colgroup>

            {{-- JUDUL --}}
            <tr class="header-green">
                <td colspan="6" class="font-bold">
                    {{ $index + 1 }}. DATA TIM {{ strtoupper($team->name) }}
                </td>
            </tr>

            {{-- INFO TIM --}}
            <tr>
                <td class="font-bold">Nama Tim</td>
                <td class="text-center">:</td>
                <td colspan="4" class="font-bold">{{ strtoupper($team->name) }}</td>
            </tr>
            <tr>
                <td class="font-bold">Asal Daerah</td>
                <td class="text-center">:</td>
                <td colspan="4">{{ $team->asal_daerah }}</td>
            </tr>
            <tr>
                <td class="font-bold">Penanggung Jawab</td>
                <td class="text-center">:</td>
                <td colspan="4">{{ $team->user->name ?? '-' }}</td>
            </tr>

            {{-- DAFTAR STAFF HEADER --}}
            <tr class="header-green text-center">
                <td rowspan="{{ max(count($team->staffs), 1) + 1 }}" class="font-bold text-left">
                    Daftar Staff
                </td>
                <td class="font-bold">No</td>
                <td class="font-bold" colspan="3">Nama Staf</td>
                <td class="font-bold">Jabatan</td>
            </tr>

            {{-- DAFTAR STAFF --}}
            @forelse ($team->staffs as $sIdx => $staff)
                <tr>
                    <td class="text-center">{{ $sIdx + 1 }}</td>
                    <td colspan="3">{{ $staff->name }}</td>
                    <td>{{ $staff->position }}</td>
                </tr>
            @empty
                <tr>
                    <td class="text-center">-</td>
                    <td colspan="4" class="text-center">Tidak ada data staff</td>
                </tr>
            @endforelse

            {{-- DAFTAR PEMAIN HEADER --}}
            <tr class="header-green text-center">
                <td rowspan="{{ max(count($team->players), 1) + 1 }}" class="font-bold text-left">
                    Daftar Pemain
                </td>
                <td class="font-bold">No</td>
                <td class="font-bold" colspan="2">Nama Pemain</td>
                <td class="font-bold" colspan="2">NIK</td>
            </tr>

            {{-- DAFTAR PEMAIN --}}
            @forelse ($team->players as $pIdx => $player)
                <tr>
                    <td class="text-center">{{ $pIdx + 1 }}</td>
                    <td colspan="2">{{ $player->name }}</td>
                    <td colspan="2">{{ $player->nik ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td class="text-center">-</td>
                    <td colspan="4" class="text-center">Tidak ada data pemain</td>
                </tr>
            @endforelse

        </table>
    @endforeach

</body>

</html>
