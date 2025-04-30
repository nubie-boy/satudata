<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ public_path('img/logo-pemko.png') }}">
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
        }
    </style>
</head>

<body>

    <img src="{{ public_path('img/logo-pemko.png') }}" align="left" class="logo1">
    <img src="{{ public_path('img/blank.jpg') }}" align="right" class="logo1">
    <div align="center">
        <span class="judul1">PEMERINTAH KOTA BANJARMASIN</span> <br>
        <span class="judul2">DINAS KOMUNIKASI, INFORMATIKA DAN STATISTIK</span> <br>
        <span class="alamat">
            Jl. RE Martadinata No.1, Kertak Baru Ilir, Kec. Banjarmasin Tengah, Kota Banjarmasin, Kalimantan Selatan
            Kode Pos 70231
        </span>
        <hr color="black">
        <hr style="margin-top: -7px;" color="black">
    </div>

    <br>

    <div style="text-align: center;">
        <label style="font-size: 18px;"><b><u>{{ $jenis_data->jenis_data }}</u></b></label> <br>
        <label>{{ $jenis_data->skpd->nama_skpd }}</label>
    </div>

    <br>

    <table width="100%" border="1">
        <thead>
            <tr>
                <th {{ $jenis_data->globalRowSpan > 0 ? 'rowspan=' . $jenis_data->globalRowSpan . '' : '' }}>No</th>
                @foreach ($jenis_data->data_attribute as $item)
                    <th
                        @if ($item->set_colspan && $item->set_colspan > 0) colspan="{{ $item->set_colspan }}" @elseif ($jenis_data->globalRowSpan > 0) rowspan="2" @endif>
                        {{ $item->nama_attribute }}</th>
                @endforeach
            </tr>

            @if ($jenis_data->globalRowSpan > 0)
                <tr>
                    @foreach ($jenis_data->data_attribute as $key => $attribute)
                        {{-- @if ($attribute->colspan > 0) --}}
                        @foreach ($attribute->attribute_detail as $item)
                            <th>{{ $item->detail_attribute }}</th>
                        @endforeach
                        {{-- @endif --}}
                    @endforeach
                </tr>
            @endif
        </thead>
        <tbody>
            @foreach ($result as $key => $item)
                <tr align="center">
                    <td>{{ $key + 1 }}</td>
                    @foreach ($item['raw_inputs'] as $index => $dataInput)
                        <td>
                            @if ($dataInput['tipe_data'] == 'number')
                                {{ $dataInput['value'] !== null && $dataInput['value'] !== ' ' ? format_rupiah($dataInput['value']) : '' }}
                            @else
                                {{ $dataInput['value'] }}
                            @endif
                        </td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th></th>
                @foreach ($sum as $index => $value)
                    @if (isset($tipeDataKolom[$index]) && $tipeDataKolom[$index] === 'number')
                        <th>{{ format_rupiah($value) }}</th>
                    @else
                        <th>-</th>
                    @endif
                @endforeach
            </tr>
        </tfoot>
    </table>


</body>

</html>
