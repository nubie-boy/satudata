<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('img/logo-pemko.png')}}">
    <title>E-Walidata</title>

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
            <label style="font-size: 50px;"><b><u>E-Walidata</u></b></label>
        </div>
    </center>

    <br>
    <br>

    <table width="100%">
        <thead>
            <tr>
                <th style="text-align: center;">No</th>
                <th style="text-align: center;">Kode SSD</th>
                <th style="text-align: center;">Uraian</th>
                <th style="text-align: center;">Satuan</th>
                <th style="text-align: center;">2020</th>
                <th style="text-align: center;">2021</th>
                <th style="text-align: center;">2022</th>
                <th style="text-align: center;">2023</th>
                <th style="text-align: center;">2024</th>
            </tr>
        </thead>
        
        <tbody>
            @foreach ($data as $item)
                <tr align="center">
                    <td>{{ $loop->iteration }}</td>
                    <td align="left">{{ $item->kodeindikator }}</td>
                    <td align="left">{{ $item->uraian_indikator }}</td>
                    <td>{{ $item->satuan }}</td>
                    <td>{{ $item->data_2020 }}</td>
                    <td>{{ $item->data_2021 }}</td>
                    <td>{{ $item->data_2022 }}</td>
                    <td>{{ $item->data_2023 }}</td>
                    <td>{{ $item->data_2024 }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>

</html>