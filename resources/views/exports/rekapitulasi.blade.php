<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Rekapitulasi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #dddddd;
            text-align: left;
            padding: 8px;
        }

        th {
            background-color: #f2f2f2;
        }
    </style>
</head>

<body>
  
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>No Daftar</th>
                <th>Nama</th>

                <th>SPI</th>
                <th>SPP</th>
                <th>Total Bayar</th>
                <th>Bayar di</th>
                <th>Tahun</th>
                <th>No teller</th>
                <th>Bukti Bayar</th>
                <th>Aksi</th>

            </tr>
        </thead>
        <tbody>
            {{-- @php
            $offset = ($data->currentPage() - 1) * $data->perPage();
        @endphp --}}
        @foreach ($data as $item)
            <tr>
                <td>{{$loop->iteration }}</td>
                
                    <td>{{ $item->pendaftar }}</td>
                    <td>{{ $item->Camaba->nama }}</td>
                    <td>{{ $item->spi }}</td>
                    <td>{{ $item->spp }}</td>
                    <td>{{ $item->spp + $item->spi }}</td>
                    @if ($item->bayar_di == 0)
                        <td>ATM</td>
                    @elseif($item->bayar_di == 1)
                        <td>BANK</td>
                    @else
                        <td> e banking</td>
                    @endif
                    <td>{{ $item->t_ajaran }}</td>

                    <td>{{ $item->id_teller }}</td>
                    
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>
