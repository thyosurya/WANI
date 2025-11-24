<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalIncome = \App\Models\Pesanan::sum('Total_Harga');
        $totalOrders = \App\Models\Pesanan::count();
        $pendingOrders = \App\Models\Pesanan::where('Status_Pesan', '!=', 'Selesai')->count();
        $recentOrders = \App\Models\Pesanan::latest('Tanggal_Pemesanan')->take(5)->get();

        return view('admin.dashboard', compact('totalIncome', 'totalOrders', 'pendingOrders', 'recentOrders'));
    }
}
