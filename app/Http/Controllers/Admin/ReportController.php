<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index()
    {
        $orders = \App\Models\Pesanan::with('pembayaran')->latest('Tanggal_Pemesanan')->paginate(10);
        return view('admin.reports.index', compact('orders'));
    }
    
    public function exportPdf(Request $request)
    {
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');
        
        // If no date filters provided, get all orders
        if (!$startDate || !$endDate) {
            $orders = \App\Models\Pesanan::with(['menu', 'pembayaran'])
                ->orderBy('Tanggal_Pemesanan', 'desc')
                ->get();
            $startDate = 'Semua';
            $endDate = 'Data';
        } else {
            // Parse dates and add time components
            $startDateTime = Carbon::parse($startDate)->startOfDay();
            $endDateTime = Carbon::parse($endDate)->endOfDay();
            
            $orders = \App\Models\Pesanan::with(['menu', 'pembayaran'])
                ->whereBetween('Tanggal_Pemesanan', [$startDateTime, $endDateTime])
                ->orderBy('Tanggal_Pemesanan', 'desc')
                ->get();
        }
        
        $totalRevenue = $orders->sum('Total_Harga');
        $totalOrders = $orders->count();
        
        $data = [
            'orders' => $orders,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'totalRevenue' => $totalRevenue,
            'totalOrders' => $totalOrders,
            'generatedAt' => Carbon::now()->format('d/m/Y H:i'),
        ];
        
        $pdf = Pdf::loadView('admin.reports.pdf', $data);
        
        $filename = 'laporan-penjualan-' . ($startDate === 'Semua' ? 'all-data' : $startDate . '-to-' . $endDate) . '.pdf';
        return $pdf->download($filename);
    }
    
    public function exportExcel(Request $request)
    {
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');
        
        // If no date filters provided, get all orders
        if (!$startDate || !$endDate) {
            $orders = \App\Models\Pesanan::with(['menu', 'pembayaran'])
                ->orderBy('Tanggal_Pemesanan', 'desc')
                ->get();
            $startDate = 'all';
            $endDate = 'data';
        } else {
            // Parse dates and add time components
            $startDateTime = Carbon::parse($startDate)->startOfDay();
            $endDateTime = Carbon::parse($endDate)->endOfDay();
            
            $orders = \App\Models\Pesanan::with(['menu', 'pembayaran'])
                ->whereBetween('Tanggal_Pemesanan', [$startDateTime, $endDateTime])
                ->orderBy('Tanggal_Pemesanan', 'desc')
                ->get();
        }
            
        $csv = "ID,Tanggal,Pelanggan,Menu,Jumlah,Total,Status,Metode Pembayaran\n";
        
        foreach ($orders as $order) {
            $csv .= sprintf(
                "%s,%s,%s,%s,%s,%s,%s,%s\n",
                $order->id_pemesana,
                $order->Tanggal_Pemesanan->format('d/m/Y H:i'),
                $order->Nama_Pelanggan,
                $order->menu ? $order->menu->Nama_Menu : 'Menu Dihapus',
                $order->jumlah,
                $order->Total_Harga,
                $order->Status_Pesan,
                $order->pembayaran ? $order->pembayaran->Metode_Pembayaran : 'Belum Bayar'
            );
        }
        
        return response($csv)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="laporan-penjualan-' . $startDate . '-to-' . $endDate . '.csv"');
    }
}
