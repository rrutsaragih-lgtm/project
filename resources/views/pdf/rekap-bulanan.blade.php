<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Rekap Bulanan Kehadiran Guru</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            font-size:12px;
        }

        .header{
            text-align:center;
            line-height:1.4;
        }

        .header h2{
            margin:0;
            font-size:20px;
        }

        .header h3{
            margin:3px 0;
            font-size:16px;
        }

        .header p{
            margin:0;
            font-size:13px;
        }

        hr{
            border:1px solid #000;
            margin-top:10px;
            margin-bottom:15px;
        }

        .judul{
            text-align:center;
            font-weight:bold;
            font-size:16px;
            margin-top:10px;
        }

        .periode{
            text-align:center;
            margin-top:5px;
            margin-bottom:15px;
        }

        .tanggal-cetak{
            text-align:right;
            font-size:11px;
            margin-bottom:10px;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        table, th, td{
            border:1px solid black;
        }

        th, td{
            padding:8px;
            text-align:center;
        }

        th{
            background:#2a5298;
            color:white;
        }

        tr:nth-child(even){
            background:#f5f5f5;
        }

        .footer{
            margin-top:50px;
            width:100%;
        }

        .ttd{
            float:right;
            text-align:center;
            width:250px;
        }
    </style>

</head>
<body>

    <div class="header">
        <h2>ABSENSI GURU</h2>
        <h3>SD NEGERI 091401 PARIKSABUNGAN</h3>
        <p>Kecamatan Dolok Pardamean</p>
        <p>Kabupaten Simalungun</p>
    </div>

    <hr>

    <div class="tanggal-cetak">
        Tanggal Cetak :
        {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('d F Y, H:i') }} WIB
    </div>

    <div class="judul">
        REKAP BULANAN KEHADIRAN GURU
    </div>

    <div class="periode">
        Bulan :
        <strong>{{ date('F', mktime(0,0,0,$bulan,1)) }} {{ $tahun }}</strong>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Guru</th>
                <th>NIP</th>
                <th>Hadir</th>
                <th>Izin</th>
                <th>Sakit</th>
                <th>Total</th>
            </tr>
        </thead>

        <tbody>

            @forelse($data as $key => $d)

            <tr>
                <td>{{ $key + 1 }}</td>
                <td style="text-align:left">{{ $d['nama'] }}</td>
                <td>{{ $d['nip'] }}</td>
                <td>{{ $d['hadir'] }}</td>
                <td>{{ $d['izin'] }}</td>
                <td>{{ $d['sakit'] }}</td>
                <td>{{ $d['total'] }}</td>
            </tr>

            @empty

            <tr>
                <td colspan="7">
                    Belum ada data.
                </td>
            </tr>

            @endforelse

        </tbody>

    </table>

    <div class="footer">
        <div class="ttd">

            Dolok Pardamean,
            {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('d F Y') }}

            <br><br>

            Kepala Sekolah

            <br><br><br><br>

            _______________________

        </div>
    </div>

</body>
</html>