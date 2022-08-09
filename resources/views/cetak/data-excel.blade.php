<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('img/logo-pemko.png')}}">
    <title>Data Statistik</title>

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

   {{-- <img src="{{ asset('img/logo-pemko.png')}}" align="left" class="logo1">
    <img src="{{ asset('img/blank.jpg')}}" align="right" class="logo1">
    <div align="center">
        <span class="judul1">PEMERINTAH KOTA BANJARMASIN</span> <br>
        <span class="judul2">DINAS KOMUNIKASI, INFORMATIKA DAN STATISTIK</span> <br>
        <span class="alamat">
            Jl. RE Martadinata No.1, Kertak Baru Ilir, Kec. Banjarmasin Tengah, Kota Banjarmasin, Kalimantan Selatan Kode Pos 70231
        </span>
        <hr color="black">
        <hr style="margin-top: -7px;" color="black">
    </div>

    <br> --}}

    <div style="text-align: center;">
        <label style="font-size: 18px;"><b><u>{{ $jenis_data->jenis_data }}</u></b></label> <br>
        <label>{{ $jenis_data->skpd->nama_skpd }}</label>
    </div>

    <br>
    <br>

    <table width="100%">
        <thead>
            <tr>
                @foreach ($jenis_data->data_attribute as $key => $attribute)
                <th {{ $attribute->rowspan > 0 ? "rowspan = ".$attribute->rowspan : '' }} {{ $attribute->colspan > 0 ? "colspan = ".$attribute->colspan : '' }}>
                    {{ $attribute->nama_attribute }}
                </th>
                @endforeach
            </tr>

            @foreach ($jenis_data->data_attribute as $key => $attribute)
                @if ($attribute->colspan > 0)
                    <tr>
                        @foreach ($attribute->attribute_detail as $item)
                            <th>{{ $item->detail_attribute }}</th>
                        @endforeach
                    </tr>
                @endif
            @endforeach
        </thead>
        <tbody>
            @foreach ($result as $key => $item)
                <tr align="center">
                    @foreach (explode(',', $item['input']) as $input)
                        <td>{{ $input }}</td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                @if ($sum != null)
                    @foreach ($sum as $jumlah)
                            <th>{{ $jumlah }}</th>
                    @endforeach
                @else
                    <th></th>
                @endif
            </tr>
        </tfoot>
    </table>


</body>

</html>