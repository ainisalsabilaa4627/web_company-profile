<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Administrator</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #333;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h2 {
            color: #8E1B20;
            margin-bottom: 5px;
            font-size: 16px;
        }

        .header h3 {
            color: #F05A2C;
            margin-top: 0;
            font-size: 13px;
        }

        .header p {
            margin-top: 5px;
            color: #666;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th {
            background-color: #F05A2C;
            color: white;
            padding: 9px;
            text-align: center;
            border: 1px solid #ddd;
        }

        td {
            padding: 8px;
            border: 1px solid #ddd;
        }

        tbody tr:nth-child(even) {
            background-color: #fff7f4;
        }

        .center {
            text-align: center;
        }

        .footer {
            margin-top: 15px;
            text-align: right;
            font-size: 9px;
            color: #666;
        }
    </style>
</head>

<body>

    <div class="header">
        <h2>PT MASTER KULINER INDONESIA</h2>
        <h3>LAPORAN DATA ADMINISTRATOR</h3>
        <p>
            Tanggal Cetak: {{ now()->format('d-m-Y H:i') }}
        </p>
    </div>

    <table>

        <thead>
            <tr>
                <th width="7%">No.</th>
                <th width="35%">Nama Administrator</th>
                <th width="38%">Email</th>
                <th width="20%">Tanggal Terdaftar</th>
            </tr>
        </thead>

        <tbody>

            @forelse ($users as $index => $user)

                <tr>
                    <td class="center">
                        {{ $index + 1 }}
                    </td>

                    <td>
                        {{ $user->name }}
                    </td>

                    <td>
                        {{ $user->email }}
                    </td>

                    <td class="center">
                        {{ $user->created_at->format('d-m-Y') }}
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="4" class="center">
                        Belum ada data administrator.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

    <div class="footer">
        Total Administrator: {{ $users->count() }}
    </div>

</body>
</html>