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

    <center>
        <div style="text-align: center;">
            <label style="font-size: 50px;"><b><u>{{ $jenis_data->jenis_data }} Tahun {{ $jenis_data->tahun }}</u></b></label> <br>
            <label style="font-size: 20px;">{{ $jenis_data->skpd->nama_skpd }}</label>
        </div>
    </center>

    <br>
    <br>

    <table width="100%">
        <thead>
            <tr>
                <th style="text-align: center;" {{ $jenis_data->globalRowSpan > 0 ? 'rowspan=' . $jenis_data->globalRowSpan . '' : '' }}>No</th>
                @foreach ($jenis_data->data_attribute as $item)
                    <th style="text-align: center;"
                        @if ($item->set_colspan && $item->set_colspan > 0) colspan="{{ $item->set_colspan }}" @elseif ($jenis_data->globalRowSpan > 0) rowspan="2" @endif>
                        {{ $item->nama_attribute }}</th>
                @endforeach
            </tr>

            @if ($jenis_data->globalRowSpan > 0)
                <tr>
                    @foreach ($jenis_data->data_attribute as $key => $attribute)
                        {{-- @if ($attribute->colspan > 0) --}}
                        @foreach ($attribute->attribute_detail as $item)
                            <th style="text-align: center;">{{ $item->detail_attribute }}</th>
                        @endforeach
                        {{-- @endif --}}
                    @endforeach
                </tr>
            @endif
        </thead>
        
        <tbody>
            @foreach ($result as $key => $item)
                <tr align="center">
                    <td style="text-align: center;">{{ $key + 1 }}</td>

                    @foreach ($item['raw_inputs'] as $index => $dataInput)
                        <td style="{{ $dataInput['tipe_data'] == 'number' ? 'text-align: right' : '' }}">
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
                
            <tr>
                @for ($i = 0; $i <= count($sum) ; $i++)
                    <th></th>
                @endfor
            </tr>

            <tr>
                <td>Catatan :</td>
            </tr>
            <tr>
                <td>{{ $jenis_data->catatan }}</td>
            </tr>
        </tfoot>
    </table>


</body>

</html>