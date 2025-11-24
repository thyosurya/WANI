<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Penjualan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            color: #333;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #ec4899;
            padding-bottom: 20px;
        }
        
        .header h1 {
            color: #ec4899;
            margin: 0;
            font-size: 24px;
        }
        
        .header p {
            margin: 5px 0;
            font-size: 14px;
            color: #666;
        }
        
        .summary {
            width: 100%;
            margin-bottom: 30px;
            background-color: #fef7ff;
            padding: 15px;
            border-radius: 8px;
            border-left: 4px solid #ec4899;
        }
        
        .summary-row {
            display: table;
            width: 100%;
        }
        
        .summary-cell {
            display: table-cell;
            text-align: center;
            width: 33.33%;
            vertical-align: top;
        }
        
        .summary-item {
            text-align: center;
        }
        
        .summary-item h3 {
            margin: 0;
            color: #ec4899;
            font-size: 18px;
        }
        
        .summary-item p {
            margin: 5px 0 0 0;
            font-size: 12px;
            color: #666;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
            font-size: 11px;
        }
        
        th {
            background-color: #ec4899;
            color: white;
            font-weight: bold;
        }
        
        tr:nth-child(even) {
            background-color: #fef7ff;
        }
        
        .status {
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 9px;
            font-weight: bold;
            text-align: center;
        }
        
        .status-pending {
            background-color: #fef3c7;
            color: #d97706;
        }
        
        .status-processing {
            background-color: #dbeafe;
            color: #2563eb;
        }
        
        .status-completed {
            background-color: #dcfce7;
            color: #16a34a;
        }
        
        .status-cancelled {
            background-color: #fee2e2;
            color: #dc2626;
        }
        
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        
        .total-row {
            background-color: #ec4899 !important;
            color: white !important;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN PENJUALAN</h1>
        <p>Periode: 
            @if($startDate === 'Semua' && $endDate === 'Data')
                Semua Data
            @else
                {{ \Carbon\Carbon::parse($startDate)->format('d F Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d F Y') }}
            @endif
        </p>
        <p>Digenerate pada: {{ $generatedAt }}</p>
    </div>

    <div class="summary">
        <div class="summary-row">
            <div class="summary-cell">
                <div class="summary-item">
                    <h3>{{ $totalOrders }}</h3>
                    <p>Total Pesanan</p>
                </div>
            </div>
            <div class="summary-cell">
                <div class="summary-item">
                    <h3>Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
                    <p>Total Pendapatan</p>
                </div>
            </div>
            <div class="summary-cell">
                <div class="summary-item">
                    <h3>Rp {{ $totalOrders > 0 ? number_format($totalRevenue / $totalOrders, 0, ',', '.') : 0 }}</h3>
                    <p>Rata-rata per Pesanan</p>
                </div>
            </div>
        </div>
    </div>

    @if($orders->count() > 0)
    <table>
        <thead>
            <tr>
                <th style="width: 8%;">ID</th>
                <th style="width: 15%;">Tanggal</th>
                <th style="width: 20%;">Pelanggan</th>
                <th style="width: 25%;">Menu</th>
                <th style="width: 8%;">Qty</th>
                <th style="width: 12%;">Total</th>
                <th style="width: 12%;">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
            <tr>
                <td>#{{ $order->id_pemesana }}</td>
                <td>{{ $order->Tanggal_Pemesanan ? $order->Tanggal_Pemesanan->format('d/m/Y H:i') : 'N/A' }}</td>
                <td>{{ $order->Nama_Pelanggan ?? 'N/A' }}</td>
                <td>{{ $order->menu ? $order->menu->Nama_Menu : 'Menu Dihapus' }}</td>
                <td style="text-align: center;">{{ $order->jumlah ?? 0 }}</td>
                <td style="text-align: right;">Rp {{ number_format($order->Total_Harga ?? 0, 0, ',', '.') }}</td>
                <td>
                    <span class="status status-{{ strtolower(str_replace(' ', '-', $order->Status_Pesan ?? 'pending')) }}">
                        {{ $order->Status_Pesan ?? 'Pending' }}
                    </span>
                </td>
            </tr>
            @endforeach
            @if($totalOrders > 0)
            <tr class="total-row">
                <td colspan="5" style="text-align: right;"><strong>TOTAL KESELURUHAN:</strong></td>
                <td style="text-align: right;"><strong>Rp {{ number_format($totalRevenue, 0, ',', '.') }}</strong></td>
                <td></td>
            </tr>
            @endif
        </tbody>
    </table>
    @else
    <div style="text-align: center; padding: 40px; color: #666;">
        <h3>Tidak ada data pesanan pada periode ini</h3>
        <p>Periode: {{ $startDate }} sampai {{ $endDate }}</p>
        <p>Silahkan pilih periode tanggal yang berbeda atau pastikan ada data pesanan</p>
    </div>
    @endif

    <div class="footer">
        <p>Laporan ini digenerate secara otomatis oleh sistem UMKM</p>
        <p>© {{ date('Y') }} UMKM Management System. All rights reserved.</p>
    </div>
</body>
</html>