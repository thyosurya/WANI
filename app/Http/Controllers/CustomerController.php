<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $kategori = $request->get('kategori');
        
        if ($kategori && $kategori !== 'semua') {
            $menus = \App\Models\Menu::where('kategori', $kategori)->get();
        } else {
            $menus = \App\Models\Menu::all();
        }
        
        $cart = Session::get('cart', []);
        $cartCount = array_sum(array_column($cart, 'quantity'));
        $cartTotal = array_sum(array_map(function($item) {
            return $item['price'] * $item['quantity'];
        }, $cart));
        
        $categories = \App\Models\Menu::distinct()->pluck('kategori');
        
        return view('customer.index', compact('menus', 'cartCount', 'cartTotal', 'categories', 'kategori'));
    }

    public function show($id)
    {
        $menu = \App\Models\Menu::findOrFail($id);
        return view('customer.show', compact('menu'));
    }

    public function addToCart(Request $request)
    {
        $menu = \App\Models\Menu::findOrFail($request->menu_id);
        $quantity = $request->quantity ?? 1;
        
        $cart = Session::get('cart', []);
        $cartKey = 'menu_' . $menu->id_menu;
        
        if (isset($cart[$cartKey])) {
            $cart[$cartKey]['quantity'] += $quantity;
        } else {
            $cart[$cartKey] = [
                'id' => $menu->id_menu,
                'name' => $menu->Nama_Menu,
                'price' => $menu->Harga,
                'image' => $menu->Gambar_Menu,
                'quantity' => $quantity
            ];
        }
        
        Session::put('cart', $cart);
        
        $cartTotal = array_sum(array_map(function($item) {
            return $item['price'] * $item['quantity'];
        }, $cart));
        
        return response()->json([
            'success' => true,
            'message' => 'Item berhasil ditambahkan ke keranjang',
            'cart_count' => array_sum(array_column($cart, 'quantity')),
            'cart_total' => $cartTotal,
            'cart_total_formatted' => 'Rp ' . number_format($cartTotal, 0, ',', '.')
        ]);
    }

    public function cart()
    {
        $cart = Session::get('cart', []);
        $cartTotal = array_sum(array_map(function($item) {
            return $item['price'] * $item['quantity'];
        }, $cart));
        
        return view('customer.cart', compact('cart', 'cartTotal'));
    }

    public function updateCart(Request $request)
    {
        $cart = Session::get('cart', []);
        $cartKey = $request->cart_key;
        
        if ($request->action === 'increase') {
            $cart[$cartKey]['quantity']++;
        } elseif ($request->action === 'decrease' && $cart[$cartKey]['quantity'] > 1) {
            $cart[$cartKey]['quantity']--;
        } elseif ($request->action === 'remove') {
            unset($cart[$cartKey]);
        }
        
        Session::put('cart', $cart);
        
        $cartTotal = array_sum(array_map(function($item) {
            return $item['price'] * $item['quantity'];
        }, $cart));
        
        return response()->json([
            'success' => true,
            'cart_total' => $cartTotal,
            'cart_total_formatted' => 'Rp ' . number_format($cartTotal, 0, ',', '.'),
            'cart_count' => array_sum(array_column($cart, 'quantity'))
        ]);
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'payment_method' => 'required|in:qris,tunai'
        ]);
        
        $cart = Session::get('cart', []);
        if (empty($cart)) {
            return redirect()->route('customer.cart')->with('error', 'Keranjang kosong');
        }
        
        $totalHarga = array_sum(array_map(function($item) {
            return $item['price'] * $item['quantity'];
        }, $cart));
        
        // Create orders for each item in cart
        $orderIds = [];
        foreach ($cart as $item) {
            $pesanan = \App\Models\Pesanan::create([
                'id_menu' => $item['id'],
                'Nama_Pelanggan' => $request->customer_name,
                'jumlah' => $item['quantity'],
                'Total_Harga' => $item['price'] * $item['quantity'],
                'Tanggal_Pemesanan' => now(),
                'Status_Pesan' => 'Pesanan Diterima',
            ]);
            
            \App\Models\Pembayaran::create([
                'id_pemesanan' => $pesanan->id_pemesana,
                'Metode_Pembayaran' => strtoupper($request->payment_method),
                'Jumlah_Bayar' => $item['price'] * $item['quantity'],
                'Status_Pembayaran' => $request->payment_method === 'tunai' ? 'Pending' : 'Pending',
                'Tanggal_Pembayaran' => now(),
            ]);
            
            $orderIds[] = $pesanan->id_pemesana;
        }
        
        // Clear cart
        Session::forget('cart');
        
        // Store order info in session for status page
        Session::put('recent_order', [
            'ids' => $orderIds,
            'customer_name' => $request->customer_name,
            'payment_method' => $request->payment_method,
            'total' => $totalHarga
        ]);
        
        return redirect()->route('customer.status');
    }

    public function status()
    {
        $recentOrder = Session::get('recent_order');
        
        if (!$recentOrder) {
            return redirect()->route('customer.index');
        }
        
        return view('customer.status', compact('recentOrder'));
    }

    public function getCartInfo()
    {
        $cart = Session::get('cart', []);
        $cartCount = array_sum(array_column($cart, 'quantity'));
        $cartTotal = array_sum(array_map(function($item) {
            return $item['price'] * $item['quantity'];
        }, $cart));
        
        return response()->json([
            'cart_count' => $cartCount,
            'cart_total' => $cartTotal,
            'cart_total_formatted' => 'Rp ' . number_format($cartTotal, 0, ',', '.')
        ]);
    }
}
