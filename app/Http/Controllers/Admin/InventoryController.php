<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $category = $request->get('category');
        $stock_filter = $request->get('stock_filter');
        
        $query = Menu::query();
        
        if ($search) {
            $query->where('Nama_Menu', 'LIKE', "%{$search}%");
        }
        
        if ($category && $category !== 'semua') {
            $query->where('kategori', $category);
        }
        
        if ($stock_filter === 'low_stock') {
            $query->where('Stok', '<=', 5);
        } elseif ($stock_filter === 'out_of_stock') {
            $query->where('Stok', 0);
        }
        
        $menus = $query->orderBy('Nama_Menu')->paginate(20);
        
        $categories = Menu::distinct()->pluck('kategori');
        $lowStockCount = Menu::where('Stok', '<=', 5)->count();
        $outOfStockCount = Menu::where('Stok', 0)->count();
        $totalItems = Menu::count();
        $totalStockValue = Menu::sum('Stok');
        
        return view('admin.inventory.index', compact(
            'menus', 'categories', 'search', 'category', 'stock_filter',
            'lowStockCount', 'outOfStockCount', 'totalItems', 'totalStockValue'
        ));
    }
    
    public function updateStock(Request $request, $id)
    {
        $request->validate([
            'stock' => 'required|integer|min:0'
        ]);
        
        $menu = Menu::findOrFail($id);
        $oldStock = $menu->Stok;
        
        $menu->update(['Stok' => $request->stock]);
        
        return response()->json([
            'success' => true,
            'message' => "Stok {$menu->Nama_Menu} berhasil diupdate dari {$oldStock} menjadi {$request->stock}",
            'old_stock' => $oldStock,
            'new_stock' => $request->stock
        ]);
    }
    
    public function bulkUpdateStock(Request $request)
    {
        $request->validate([
            'updates' => 'required|array',
            'updates.*.id' => 'required|exists:menu,id_menu',
            'updates.*.stock' => 'required|integer|min:0'
        ]);
        
        foreach ($request->updates as $update) {
            Menu::where('id_menu', $update['id'])
                ->update(['Stok' => $update['stock']]);
        }
        
        return response()->json([
            'success' => true,
            'message' => 'Stok berhasil diupdate untuk ' . count($request->updates) . ' item'
        ]);
    }
    
    public function restockAlert()
    {
        $lowStockItems = Menu::where('Stok', '<=', 5)->get();
        $outOfStockItems = Menu::where('Stok', 0)->get();
        
        return response()->json([
            'low_stock' => $lowStockItems,
            'out_of_stock' => $outOfStockItems,
            'low_stock_count' => $lowStockItems->count(),
            'out_of_stock_count' => $outOfStockItems->count()
        ]);
    }
}