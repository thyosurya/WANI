<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $sort = $request->get('sort', 'orders_count');
        
        $query = DB::table('pesanan')
            ->select('Nama_Pelanggan')
            ->selectRaw('COUNT(*) as orders_count')
            ->selectRaw('SUM(Total_Harga) as total_spent')
            ->selectRaw('MAX(Tanggal_Pemesanan) as last_order')
            ->selectRaw('MIN(Tanggal_Pemesanan) as first_order')
            ->groupBy('Nama_Pelanggan');
        
        if ($search) {
            $query->where('Nama_Pelanggan', 'LIKE', "%{$search}%");
        }
        
        switch ($sort) {
            case 'total_spent':
                $query->orderBy('total_spent', 'desc');
                break;
            case 'last_order':
                $query->orderBy('last_order', 'desc');
                break;
            case 'name':
                $query->orderBy('Nama_Pelanggan', 'asc');
                break;
            default:
                $query->orderBy('orders_count', 'desc');
        }
        
        // Convert to collection and paginate manually
        $allCustomers = $query->get();
        $perPage = 20;
        $currentPage = request()->get('page', 1);
        $customers = $allCustomers->forPage($currentPage, $perPage);
        
        // Create pagination
        $pagination = new \Illuminate\Pagination\LengthAwarePaginator(
            $customers,
            $allCustomers->count(),
            $perPage,
            $currentPage,
            ['path' => request()->url(), 'pageName' => 'page']
        );
        
        $totalCustomers = $allCustomers->count();
        $totalOrders = $allCustomers->sum('orders_count');
        $totalRevenue = $allCustomers->sum('total_spent');
        $avgOrderValue = $totalOrders > 0 ? $totalRevenue / $totalOrders : 0;
        
        return view('admin.users.index', compact(
            'pagination', 'search', 'sort',
            'totalCustomers', 'totalOrders', 'totalRevenue', 'avgOrderValue'
        ));
    }
    
    public function show($name)
    {
        $customerName = urldecode($name);
        
        $customerOrders = Pesanan::with(['menu', 'pembayaran'])
            ->where('Nama_Pelanggan', $customerName)
            ->orderBy('Tanggal_Pemesanan', 'desc')
            ->get();
        
        if ($customerOrders->isEmpty()) {
            abort(404);
        }
        
        $customerStats = [
            'name' => $customerName,
            'total_orders' => $customerOrders->count(),
            'total_spent' => $customerOrders->sum('Total_Harga'),
            'first_order' => $customerOrders->min('Tanggal_Pemesanan'),
            'last_order' => $customerOrders->max('Tanggal_Pemesanan'),
            'avg_order_value' => $customerOrders->avg('Total_Harga'),
        ];
        
        // Favorite items
        $favoriteItems = $customerOrders->groupBy('id_menu')
            ->map(function ($orders) {
                $menu = $orders->first()->menu;
                return [
                    'menu' => $menu,
                    'order_count' => $orders->count(),
                    'total_quantity' => $orders->sum('jumlah'),
                    'total_spent' => $orders->sum('Total_Harga')
                ];
            })
            ->sortByDesc('order_count')
            ->take(5);
        
        return view('admin.users.show', compact('customerStats', 'customerOrders', 'favoriteItems'));
    }
    
    public function analytics()
    {
        // Customer growth over time
        $customerGrowth = DB::table('pesanan')
            ->select(DB::raw('DATE(Tanggal_Pemesanan) as date'))
            ->selectRaw('COUNT(DISTINCT Nama_Pelanggan) as new_customers')
            ->groupBy(DB::raw('DATE(Tanggal_Pemesanan)'))
            ->orderBy('date')
            ->get();
        
        // Top customers
        $topCustomers = DB::table('pesanan')
            ->select('Nama_Pelanggan')
            ->selectRaw('COUNT(*) as orders_count')
            ->selectRaw('SUM(Total_Harga) as total_spent')
            ->groupBy('Nama_Pelanggan')
            ->orderBy('total_spent', 'desc')
            ->limit(10)
            ->get();
        
        // Customer segments
        $customerSegments = DB::table('pesanan')
            ->select('Nama_Pelanggan')
            ->selectRaw('SUM(Total_Harga) as total_spent')
            ->groupBy('Nama_Pelanggan')
            ->get()
            ->groupBy(function($customer) {
                if ($customer->total_spent >= 500000) return 'VIP';
                if ($customer->total_spent >= 200000) return 'Premium';
                if ($customer->total_spent >= 50000) return 'Regular';
                return 'New';
            })
            ->map->count();
        
        return response()->json([
            'customer_growth' => $customerGrowth,
            'top_customers' => $topCustomers,
            'customer_segments' => $customerSegments
        ]);
    }
}