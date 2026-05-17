<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Laporan Data Mobil</title>

    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            color: #333;
            margin: 30px;
            font-size: 13px;
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
        }

        .header h1 {
            margin: 0;
            font-size: 26px;
            color: #222;
        }

        .header p {
            margin-top: 6px;
            color: #666;
            font-size: 14px;
        }

        .line {
            width: 100%;
            border-top: 2px solid #444;
            margin-top: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        thead {
            background-color: #f2f2f2;
        }

        th {
            border: 1px solid #999;
            padding: 10px;
            text-align: center;
            font-size: 13px;
        }

        td {
            border: 1px solid #999;
            padding: 8px;
            vertical-align: middle;
        }

        tbody tr:nth-child(even) {
            background-color: #fafafa;
        }

        .text-center {
            text-align: center;
        }

        .cover-img {
            border-radius: 4px;
            border: 1px solid #ccc;
            padding: 2px;
        }

        .empty-image {
            color: #888;
            font-style: italic;
            font-size: 12px;
        }

        .footer {
            margin-top: 30px;
            text-align: right;
            color: #666;
            font-size: 12px;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1>Data Mobil</h1>
        <p>Laporan Data Mobil Tahun {{ date('Y') }}</p>
        <div class="line"></div>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">NO</th>
                <th width="20%">MEREK</th>
                <th width="20%">MODEL</th>
                <th width="10%">TAHUN</th>
                <th width="15%">WARNA</th>
                <th width="30%">GAMBAR</th>
            </tr>
        </thead>

        <tbody>
            @php $no = 1; @endphp

            @foreach ($cars as $car)
                <tr>
                    <td class="text-center">{{ $no++ }}</td>
                    <td>{{ $car->merk }}</td>
                    <td>{{ $car->model }}</td>
                    <td class="text-center">{{ $car->year }}</td>
                    <td>{{ $car->color }}</td>
                    <td class="text-center">
                        @if ($car->picture !== null)
                            <img
                                src="{{ public_path('storage/pictures/' . $car->picture) }}"
                                width="75"
                                class="cover-img"
                            />
                        @else
                            <span class="empty-image">Gambar tidak tersedia</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada: {{ date('d M Y') }}
    </div>

</body>

</html>