<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan KlikKartini</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11px;
            color: #333333;
            margin: 0;
            padding: 0;
        }

        /* Kop Surat Header */
        .kop-table {
            width: 100%;
            border-bottom: 3px double #16A34A;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }

        .kop-logo {
            font-size: 22px;
            font-weight: bold;
            color: #16A34A;
        }

        .kop-info {
            font-size: 10px;
            color: #555555;
            line-height: 1.4;
        }

        .report-title {
            text-align: center;
            font-size: 14px;
            font-weight: bold;
            text-transform: uppercase;
            color: #0F172A;
            margin-bottom: 5px;
        }

        .report-period {
            text-align: center;
            font-size: 10px;
            color: #666666;
            margin-bottom: 15px;
        }

        /* Summary Cards Box */
        .summary-box {
            width: 100%;
            margin-bottom: 15px;
        }

        .summary-card {
            background-color: #F8FAFC;
            border: 1px solid #E2E8F0;
            padding: 8px 12px;
            border-radius: 6px;
            text-align: center;
        }

        .summary-card span {
            font-size: 9px;
            color: #64748B;
            text-transform: uppercase;
            display: block;
        }

        .summary-card strong {
            font-size: 13px;
            color: #16A34A;
        }

        /* Table Data */
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        table.data-table th {
            background-color: #16A34A;
            color: #ffffff;
            font-weight: bold;
            padding: 7px 6px;
            text-align: left;
            font-size: 10px;
            border: 1px solid #15803D;
        }

        table.data-table td {
            padding: 6px;
            border: 1px solid #E2E8F0;
            font-size: 10px;
        }

        table.data-table tr:nth-child(even) {
            background-color: #F8FAFC;
        }

        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .fw-bold { font-weight: bold; }

        /* Signature block */
        .signature-table {
            width: 100%;
            margin-top: 30px;
        }

        .signature-title {
            font-size: 10px;
            color: #555555;
            margin-bottom: 50px;
        }
    </style>
</head>
<body>

    <!-- Header Kop Surat -->
    <table class="kop-table">
        <tr>
            <td style="width: 60%;">
                <div class="kop-logo">KLIKKARTINI</div>
                <div class="kop-info">
                    Toko Kelontong Modern & Belanja Sembako Terpercaya<br>
                    Jl. Kartini No. 45, Coblong, Kota Bandung, Jawa Barat<br>
                    Telp: (022) 7890-1234 | Email: support@klikkartini.com
                </div>
            </td>
            <td style="width: 40%; text-align: right;" class="kop-info">
                <strong>Dicetak Pada:</strong> {{ date('d-m-Y H:i') }} WIB<br>
                <strong>Operator:</strong> Admin Backoffice<br>
                <strong>Status:</strong> Terverifikasi
            </td>
        </tr>
    </table>

    <!-- Title & Period -->
    <div class="report-title">LAPORAN REKAPITULASI PENJUALAN & ANALISIS PRODUK</div>
    <div class="report-period">PERIODE: {{ \App\Helpers\Helper::tgl_indo($startDate) }} s/d {{ \App\Helpers\Helper::tgl_indo($endDate) }}</div>

    <!-- Summary Box -->
    <table class="summary-box" cellspacing="5">
        <tr>
            <td style="width: 33%;">
                <div class="summary-card">
                    <span>Total Transaksi</span>
                    <strong>{{ number_format($totalTransactions) }} Transaksi</strong>
                </div>
            </td>
            <td style="width: 33%;">
                <div class="summary-card">
                    <span>Total Terjual</span>
                    <strong>{{ number_format($totalItemsSold) }} Pcs Barang</strong>
                </div>
            </td>
            <td style="width: 34%;">
                <div class="summary-card">
                    <span>Total Pendapatan Omset</span>
                    <strong>{{ \App\Helpers\Helper::rp($totalRevenue) }}</strong>
                </div>
            </td>
        </tr>
    </table>

    <!-- Analisis Produk Terlaris & Kurang Laku Section -->
    <div style="margin-bottom: 15px;">
        <strong style="font-size: 11px; color: #0F172A; text-transform: uppercase;">ANALISIS PERFORMA PRODUK:</strong>
        <table style="width: 100%; margin-top: 5px;" cellspacing="5">
            <tr>
                <td style="width: 50%; vertical-align: top;">
                    <div style="border: 1px solid #16A34A; padding: 8px; border-radius: 4px; background-color: #F0FDF4;">
                        <strong style="color: #15803D; font-size: 10px;">TOP 5 PRODUK TERLARIS:</strong>
                        <ol style="margin: 5px 0 0 15px; padding: 0; font-size: 9.5px;">
                            @forelse($topSellingProducts as $tp)
                                <li><strong>{{ $tp->product_name }}</strong> — {{ $tp->total_qty }} Terjual ({{ \App\Helpers\Helper::rp($tp->total_sales) }})</li>
                            @empty
                                <li>Belum ada data transaksi</li>
                            @endforelse
                        </ol>
                    </div>
                </td>
                <td style="width: 50%; vertical-align: top;">
                    <div style="border: 1px solid #CBD5E1; padding: 8px; border-radius: 4px; background-color: #F8FAFC;">
                        <strong style="color: #475569; font-size: 10px;">5 PRODUK KURANG LAKU:</strong>
                        <ol style="margin: 5px 0 0 15px; padding: 0; font-size: 9.5px;">
                            @foreach($slowSellingProducts as $sp)
                                <li><strong>{{ $sp->name }}</strong> — {{ $sp->sold_qty }} Terjual (Stok: {{ $sp->stock }})</li>
                            @endforeach
                        </ol>
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <!-- Data Table -->
    <strong style="font-size: 11px; color: #0F172A; text-transform: uppercase; display: block; margin-bottom: 5px;">RINCIAN TRANSAKSI PESANAN:</strong>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 5%;" class="text-center">No</th>
                <th style="width: 25%;">No. Invoice</th>
                <th style="width: 15%;">Tanggal</th>
                <th style="width: 20%;">Pelanggan</th>
                <th style="width: 15%;" class="text-right">Subtotal</th>
                <th style="width: 20%;" class="text-right">Grand Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $index => $order)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td><strong>{{ $order->invoice_number }}</strong></td>
                    <td>{{ \App\Helpers\Helper::tgl_indo($order->created_at) }}</td>
                    <td>{{ $order->recipient_name }}</td>
                    <td class="text-right">{{ \App\Helpers\Helper::rp($order->subtotal) }}</td>
                    <td class="text-right fw-bold" style="color: #16A34A;">{{ \App\Helpers\Helper::rp($order->grand_total) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center" style="padding: 15px;">Tidak ada transaksi pesanan pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td colspan="5" class="text-right fw-bold" style="background-color: #E2E8F0; padding: 7px;">TOTAL PENJUALAN KESELURUHAN:</td>
                <td class="text-right fw-bold" style="background-color: #DCFCE7; color: #15803D; font-size: 11px; padding: 7px;">{{ \App\Helpers\Helper::rp($totalRevenue) }}</td>
            </tr>
        </tfoot>
    </table>

    <!-- Signature Block -->
    <table class="signature-table">
        <tr>
            <td style="width: 70%;"></td>
            <td style="width: 30%; text-align: center;">
                <div class="signature-title">
                    Bandung, {{ \App\Helpers\Helper::tgl_indo(date('Y-m-d')) }}<br>
                    <strong>Manajer Toko KlikKartini</strong>
                </div>
                <br><br><br>
                <div style="border-bottom: 1px solid #333; width: 150px; margin: 0 auto;"></div>
                <div style="font-size: 9px; color: #666; margin-top: 3px;">Tanda Tangan & Cap Resmi</div>
            </td>
        </tr>
    </table>

</body>
</html>
