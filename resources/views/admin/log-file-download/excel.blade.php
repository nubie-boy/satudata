<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('img/logo-pemko.png')}}">
    <title>Data Log Download File</title>

    <style>
        table {
            border-collapse: collapse;
            border: 1px dashed #000;
        }
    </style>
</head>

<body>

    <center>
        <h1><b><u>Log Download File</u></b></h1>
    </center>

    <br>

    <table width="100%" border="1">
        <thead>
            <tr>
                <th style="text-align: center; font-weight: bold; font-size: 14px">No</th>
                <th style="text-align: center; font-weight: bold; font-size: 14px">Email</th>
                <th style="text-align: center; font-weight: bold; font-size: 14px">Jenis Data</th>
                <th style="text-align: center; font-weight: bold; font-size: 14px">Jenis File</th>
                <th style="text-align: center; font-weight: bold; font-size: 14px">Tanggal Download</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $item)
                <tr>
                    <td align="center">{{ $loop->iteration }}</td>
                    <td align="left">{{ $item->email }}</td>
                    <td align="left">{{ $item->jenis_data }}</td>
                    <td align="center">{{ $item->jenis_file }}</td>
                    <td align="center">{{ \carbon\carbon::parse($item->created_at)->translatedFormat('d F Y') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>


</body>

</html>