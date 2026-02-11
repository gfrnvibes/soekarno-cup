<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Tim</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f0f0f0;
            font-weight: bold;
            text-align: center;
        }

        td {
            text-align: center;
        }

        .team-name {
            font-weight: bold;
            text-align: left;
        }

        .page-break {
            page-break-after: always;
        }
    </style>
</head>

<body>
    <h2>Laporan Data Tim, Staff, dan Pemain</h2>
    <p style="text-align: center;">Tanggal: {{ now()->format('d-m-Y') }}</p>

    <table>
        <thead>
            <tr>
                <th colspan="3">Informasi Tim</th>
                <th colspan="2">Data Staff</th>
                <th colspan="2">Data Pemain</th>
            </tr>
            <tr>
                <th>Nama Tim</th>
                <th>Asal Daerah</th>
                <th>Penanggung Jawab</th>
                <th>Nama Staff</th>
                <th>Jabatan</th>
                <th>Nama Pemain</th>
                <th>No. Punggung</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($teams as $team)
                @php
                    $staffs = $team->staffs;
                    $players = $team->players;
                    $maxRows = max($staffs->count(), $players->count(), 1);
                @endphp

                @for ($i = 0; $i < $maxRows; $i++)
                    <tr>
                        @if ($i === 0)
                            <td class="team-name" rowspan="{{ $maxRows }}">{{ $team->name }}</td>
                            <td rowspan="{{ $maxRows }}">{{ $team->asal_daerah }}</td>
                            <td rowspan="{{ $maxRows }}">{{ $team->user->name ?? '-' }}</td>
                        @endif
                        <td>{{ $staffs[$i]->name ?? '-' }}</td>
                        <td>{{ $staffs[$i]->position ?? '-' }}</td>
                        <td>{{ $players[$i]->name ?? '-' }}</td>
                        <td>{{ $players[$i]->back_number ?? '-' }}</td>
                    </tr>
                @endfor
            @endforeach
        </tbody>
    </table>
</body>

</html>
