<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Pengadaan - CV SUMBER PINUS JAYA </title>
    <style>
        body {
            font-family: 'Helvetica', Arial, sans-serif;
            font-size: 11px;
            color: #333;
            margin: 0;
            padding: 0;
        }

        /* Kop Surat */
        .header {
            text-align: center;
            border-bottom: 2px solid #1a3a32;
            margin-bottom: 20px;
            padding-bottom: 10px;
        }

        .header h1 {
            margin: 0;
            font-size: 22px;
            color: #1a3a32;
            text-transform: uppercase;
        }

        .header p {
            margin: 2px 0;
            font-size: 10px;
            color: #666;
        }

        .title-report {
            text-align: center;
            text-transform: uppercase;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 20px;
            text-decoration: underline;
        }

        /* Style Tabel */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th {
            background-color: #1a3a32;
            color: white;
            padding: 10px 5px;
            text-align: center;
            text-transform: uppercase;
            font-size: 9px;
            border: 1px solid #1a3a32;
        }

        td {
            padding: 8px 5px;
            border: 1px solid #ddd;
            vertical-align: middle;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .font-bold {
            font-weight: bold;
        }

        
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

     
        .footer-table {
            margin-top: 30px;
            width: 100%;
            border: none;
        }

        .footer-table td {
            border: none;
            width: 50%;
        }

        .signature-space {
            height: 60px;
        }

        .summary-box {
            background-color: #f4f7f6;
            padding: 10px;
            border-left: 4px solid #1a3a32;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1>CV. SUMBER PINUS</h1>
        <p>Jl. Raya Jegles Gg. I No.31, Blabak, Kec. Pesantren, Kota Kediri, Jawa Timur 64135 | Email: cvsumberpinusjaya@gmail.com</p>
        <p>Telp: 0823 3313 0315 | Website: https://spjteakfurniture.yolasite.com/</p>
    </div>

    <div class="title-report">Laporan Riwayat Pengadaan Barang (Diterima)</div>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Jenis Kayu</th>
                <th>Supplier</th>
                <th>Kendaraan / Nopol</th>
                <th>Volume (M³)</th>
                <th>Fisik (Btg)</th>
                <th>Total Biaya</th>
            </tr>
        </thead>
        <tbody>
            @php $no = 1; @endphp
            @foreach($pengadaans as $p)
            <tr>
                <td class="text-center">{{ $no++ }}</td>
                <td class="text-center">{{ \Carbon\Carbon::parse($p->tanggal_pemesanan)->format('d/m/Y') }}</td>
                <td class="font-bold">{{ $p->barang->nama_barang ?? '-' }}</td>
                <td>{{ $p->nama_supplier }}</td>
                <td class="text-center">
                    {{ $p->jenis_kendaraan ?? '-' }} <br>
                    <small style="color: #666;">[{{ $p->nopol ?? '-' }}]</small>
                </td>
                <td class="text-center">{{ $p->jumlah }}</td>
                <td class="text-center">{{ $p->jumlah_biji ?? 0 }}</td>
                <td class="text-right font-bold">Rp {{ number_format($p->total_biaya, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>

        <tfoot>
            <tr>
                <td colspan="7" class="text-right font-bold" style="background-color: #f4f7f6;"> TOTAL PENGELUARAN</td>
                <td class="text-right font-bold" style="background-color: #f4f7f6; color: #1a3a32; font-size: 12px;">
                    Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}
                </td>
            </tr>
        </tfoot>
    </table>

    <table class="footer-table">
        <tr>
            <td></td>
            <td class="text-center">
                <p>Kediri, {{ date('d F Y') }}</p>
                <p>Mengetahui, <br><strong>Owner CV Sumber Pinus</strong></p>
                <div class="signature-space"></div>
                <p><strong>( Bambang Sugiono )</strong></p>
            </td>
        </tr>
    </table>

</body>

</html>