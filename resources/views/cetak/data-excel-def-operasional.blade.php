<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('img/logo-pemko.png')}}">
    <title>Definisi Operasional</title>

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
            <label style="font-size: 50px;"><b><u>Definisi Operasional</u></b></label>
        </div>
    </center>

    <br>
    <br>

    <table width="100%">
        <thead>
            <tr>
                <th style="text-align: center;">No</th>
                <th style="text-align: center;">Variabel</th>
                <th style="text-align: center;">Definisi Operasional</th>
            </tr>
        </thead>
        
        <tbody>
            @foreach ($data as $item)
                <tr>
                    <td style="text-align: center;">{{ $loop->iteration }}</td>
                    <td align="left">{{ $item->variabel }}</td>
                    <td align="left">{{ $item->definisi_operasional }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>

</html>