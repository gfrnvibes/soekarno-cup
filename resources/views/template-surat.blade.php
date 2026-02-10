<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Surat Keputusan</title>

    <style>
        @page {
            margin: 2cm 2cm 2cm 3cm;
        }

        .kop-surat {
            text-align: center;
            border-bottom: 3px solid #000;
            padding-bottom: 2px;
            margin-bottom: 2px;
        }

        .garis-tipis {
            border-bottom: 1px solid #000;
            margin-bottom: 20px;
        }

        .isi-surat {
            margin-top: 20px;
            text-align: justify;
        }

        .tanda-tangan {
            float: right;
            width: 300px;
            text-align: center;
            margin-top: 50px;
        }

        .qr-code {
            width: 100px;
            height: 100px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 4px;
            vertical-align: top;
        }

        .judul {
            text-align: center;
            margin-top: 20px;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>

    <!-- KOP SURAT -->
    <div class="kop-surat">
        <h3>PEMERINTAH __________________________</h3>
        <h3>__________________________</h3>
        <p>Alamat: __________________________ | Telp: __________________________</p>
    </div>
    <div class="garis-tipis"></div>

    <!-- JUDUL -->
    <div class="judul">
        <h3><u>SURAT KEPUTUSAN</u></h3>
        <p>Nomor: 012/SK-TIM/II/2026</p>
        <p><strong>TENTANG</strong></p>
        <p><strong>PENDAFTARAN DAN PENGESAHAN TIM SEPAK BOLA</strong></p>
    </div>

    <!-- ISI -->
    <div class="isi-surat">
        <p>Yang bertanda tangan di bawah ini:</p>

        <table>
            <tr>
                <td width="30%">Nama</td>
                <td width="5%">:</td>
                <td>__________________________</td>
            </tr>
            <tr>
                <td>Jabatan</td>
                <td>:</td>
                <td>__________________________</td>
            </tr>
            <tr>
                <td>Instansi</td>
                <td>:</td>
                <td>__________________________</td>
            </tr>
        </table>

        <p>Dengan ini menetapkan bahwa:</p>

        <table>
            <tr>
                <td width="30%">Nama Tim</td>
                <td width="5%">:</td>
                <td>{{ $record->name ?? 'N/A' }}</td>
            </tr>
            <tr>
                <td>Asal Daerah</td>
                <td>:</td>
                <td>{{ $record->asal_daerah ?? 'N/A' }}</td>
            </tr>
            <tr>
                <td>Nama Manager</td>
                <td>:</td>
                <td>{{ $record->user->name ?? 'N/A' }}</td>
            </tr>
            <tr>
                <td>Nama Pelatih</td>
                <td>:</td>
                <td>__________________________</td>
            </tr>
        </table>

        <p>Telah <strong>resmi terdaftar dan disahkan</strong> sebagai peserta dalam kegiatan/turnamen:</p>

        <table>
            <tr>
                <td width="30%">Nama Turnamen</td>
                <td width="5%">:</td>
                <td>Soekarno Cup</td>
            </tr>
            <tr>
                <td>Penyelenggara</td>
                <td>:</td>
                <td>Partai Demokrasi Indonesia Perjuangan</td>
            </tr>
            <tr>
                <td>Tempat</td>
                <td>:</td>
                <td>__________________________</td>
            </tr>
            <tr>
                <td>Tanggal</td>
                <td>:</td>
                <td>__________________________</td>
            </tr>
        </table>

        <p>Dengan ketentuan sebagai berikut:</p>
        <ol>
            <li>Tim dinyatakan sah sebagai peserta turnamen.</li>
            <li>Wajib menaati seluruh peraturan yang ditetapkan panitia.</li>
            <li>Menjunjung tinggi sportivitas dan fair play.</li>
        </ol>

        <p>
            Surat Keputusan ini berlaku sejak tanggal ditetapkan dan digunakan sebagaimana mestinya.
        </p>
    </div>

    <!-- TANDA TANGAN -->
    <div class="tanda-tangan">
        <p>Ditetapkan di : ____________________</p>
        <p>Pada tanggal : ____________________</p>
        <br><br><br>
        <p><strong>(__________________________)</strong></p>
        <p>Nama Terang</p>
        <p>Jabatan</p>
    </div>

</body>

</html>