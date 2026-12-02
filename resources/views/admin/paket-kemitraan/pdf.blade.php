<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Data Paket Kemitraan MKI</title>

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
        <p>LAPORAN DATA PAKET KEMITRAAN</p>
        <p>Tanggal Cetak: {{ now()->format('d-m-Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No.</th>
                <th width="22%">Nama Brand</th>
                <th width="15%">Jenis Paket</th>
                <th width="17%">Harga Normal</th>
                <th width="17%">Harga Promo</th>
                <th width="24%">Label Hemat</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($paketKemitraans as $paket)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>

                    <td>
                        {{ $paket->brand->nama_brand ?? '-' }}
                    </td>

                    <td>{{ $paket->jenis_paket }}</td>

                    <td>
                        Rp {{ number_format($paket->harga_normal, 0, ',', '.') }}
                    </td>

                    <td>
                        Rp {{ number_format($paket->harga_promo, 0, ',', '.') }}
                    </td>

                    <td>
                        {{ $paket->label_hemat ?? '-' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="center">
                        Belum ada data paket kemitraan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Total Paket Kemitraan: {{ $paketKemitraans->count() }} data
        <br>
        PT Master Kuliner Indonesia
    </div>

</body>
</html>
