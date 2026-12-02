<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Data Brand MKI</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #333;
        }

        .header {
            text-align: center;
            margin-bottom: 22px;
        }

        .header h2 {
            color: #8E1B20;
            margin-bottom: 5px;
        }

        .header p {
            color: #777;
            margin: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background-color: #F05A2C;
            color: white;
            padding: 10px 7px;
            text-align: center;
        }

        td {
            border: 1px solid #ddd;
            padding: 8px;
            vertical-align: top;
        }

        tr:nth-child(even) {
            background-color: #fff7f4;
        }

        .center {
            text-align: center;
        }

        .footer {
            margin-top: 20px;
            font-size: 9px;
            color: #777;
        }
    </style>
</head>

<body>

    <div class="header">
        <h2>PT MASTER KULINER INDONESIA</h2>
        <p>LAPORAN DATA BRAND KULINER</p>
        <p>Tanggal Cetak: {{ now()->format('d-m-Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No.</th>
                <th width="25%">Nama Brand</th>
                <th width="20%">Kategori</th>
                <th width="12%">Jumlah Paket</th>
                <th width="38%">Deskripsi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($brands as $brand)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td>{{ $brand->nama_brand }}</td>
                    <td>{{ $brand->kategori }}</td>
                    <td class="center">
                        {{ $brand->paket_kemitraan_count }}
                    </td>
                    <td>
                        {{ $brand->deskripsi_singkat ?? '-' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="center">
                        Belum ada data brand.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Total Brand: {{ $brands->count() }} data
        <br>
        PT Master Kuliner Indonesia
    </div>

</body>
</html>
