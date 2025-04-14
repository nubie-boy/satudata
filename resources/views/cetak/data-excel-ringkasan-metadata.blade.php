<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('img/logo-pemko.png')}}">
    <title>Ringkasan Metadata</title>

    <style>
        .judul1 {
            font-size: 25px;
            font-weight: bold;
            text-align: center;
        }

        .judul2 {
            font-size: 18px;
            font-weight: bold;
            text-align: center;
        }

        .alamat {
            font-size: 12px;
            text-align: center;
            font-weight: bold;
        }

        .logo1 {
            width: 70px;
            height: 85px;
            margin-top: -8px;
        }

        table {
            border-collapse: collapse;
            border: 1px dashed #000;
        }
    </style>
</head>

<body>

    <center>
        <div style="text-align: center;">
            <label style="font-size: 50px;"><b><u>Ringkasan Metadata</u></b></label>
        </div>
    </center>

    <br>
    <br>

    <table width="100%">
        <tr>
            <th>Judul Data</th>
            <td>:</td>
            <td>{{ $data->jenis_data }}</td>
        </tr>
        <tr>
            <th>Tema</th>
            <td>:</td>
            <td>
                {{ !empty($data->bidang_urusan) ? $data->bidang_urusan->bidang_urusan : '' }}
            </td>
        </tr>
        <tr>
            <th>Tahun</th>
            <td>:</td>
            <td style="text-align: left;">{{ $data->tahun }}</td>
        </tr>
        <tr>
            <th>Penyelenggara</th>
            <td>:</td>
            <td>{{ $data->skpd->nama_skpd }}</td>
        </tr>
        <tr>
            <th>Alamat Penyelenggara</th>
            <td>:</td>
            <td>{{ $data->alamat_penyelenggara }}</td>
        </tr>
        <tr>
            <th>Penanggung Jawab</th>
            <td>:</td>
            <td>{{ $data->penanggung_jawab }}</td>
        </tr>
        <tr>
            <th>Jabatan Penanggung Jawab</th>
            <td>:</td>
            <td>{{ $data->jabatan_penanggung_jawab }}</td>
        </tr>
        <tr>
            <th>Tujuan Kegiatan</th>
            <td>:</td>
            <td>{{ $data->tujuan_kegiatan }}</td>
        </tr>
        <tr>
            <th>Klasifikasi Akses Data</th>
            <td>:</td>
            <td>{{ $data->klasifikasi_akses_data }}</td>
        </tr>
        <tr>
            <th>Frekuensi Pemutakhiran Data</th>
            <td>:</td>
            <td>{{ $data->frekuensi_pemutakhiran_data }}</td>
        </tr>
        <tr>
            <th>Variabel Utama</th>
            <td>:</td>
            <td>{{ $data->variabel_utama }}</td>
        </tr>
        <tr>
            <th>Cakupan Wilayah</th>
            <td>:</td>
            <td>{{ $data->cakupan_wilayah }}</td>
        </tr>
        <tr>
            <th>Cara Pengumpulan Data</th>
            <td>:</td>
            <td>{{ $data->cara_pengumpulan_data }}</td>
        </tr>
        <tr>
            <th>Petugas Pengumpulan Data</th>
            <td>:</td>
            <td>{{ $data->petugas_pengumpulan_data }}</td>
        </tr>
    </table>

</body>

</html>