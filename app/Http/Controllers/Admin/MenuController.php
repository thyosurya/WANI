<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        $menus = \App\Models\Menu::all();
        return view('admin.menu.index', compact('menus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'Nama_Menu' => 'required',
            'Deskripsi' => 'required',
            'Harga' => 'required|numeric',
            'Stok' => 'required|numeric',
            'Gambar_Menu' => 'nullable|image',
            'kategori' => 'required|in:Makanan,Minuman,Snack',
        ]);

        // Handle file upload
        $imagePath = 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60';
        if ($request->hasFile('Gambar_Menu')) {
            $file = $request->file('Gambar_Menu');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images/menu'), $fileName);
            $imagePath = '/images/menu/' . $fileName;
        }

        // Assuming there is at least one UMKM, or we create one if not exists
        $umkm = \App\Models\Umkm::first();
        if (!$umkm) {
            $umkm = \App\Models\Umkm::create([
                'Nama_UMKM' => 'Winalya\'s',
                'Nama_Pemilik' => 'Admin',
                'Alamat' => 'Jl. Contoh No. 1',
                'No_Telpon' => '08123456789',
                'Username' => 'admin',
                'Password' => bcrypt('password'),
            ]);
        }

        \App\Models\Menu::create([
            'id_UMKM' => $umkm->id_UMKM,
            'Nama_Menu' => $request->Nama_Menu,
            'Deskripsi' => $request->Deskripsi,
            'Harga' => $request->Harga,
            'Stok' => $request->Stok,
            'Gambar_Menu' => $imagePath,
            'kategori' => $request->kategori ?? 'Makanan',
        ]);

        return redirect()->route('admin.menu.index')->with('success', 'Menu created successfully.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'Nama_Menu' => 'required',
            'Deskripsi' => 'required',
            'Harga' => 'required|numeric',
            'Stok' => 'required|numeric',
            'Gambar_Menu' => 'nullable|image',
            'kategori' => 'required|in:Makanan,Minuman,Snack',
        ]);

        $menu = \App\Models\Menu::findOrFail($id);
        
        // Handle file upload
        $imagePath = $menu->Gambar_Menu; // Keep existing image
        if ($request->hasFile('Gambar_Menu')) {
            $file = $request->file('Gambar_Menu');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images/menu'), $fileName);
            $imagePath = '/images/menu/' . $fileName;
        }

        $menu->update([
            'Nama_Menu' => $request->Nama_Menu,
            'Deskripsi' => $request->Deskripsi,
            'Harga' => $request->Harga,
            'Stok' => $request->Stok,
            'Gambar_Menu' => $imagePath,
            'kategori' => $request->kategori,
        ]);

        return redirect()->route('admin.menu.index')->with('success', 'Menu updated successfully.');
    }

    public function destroy($id)
    {
        $menu = \App\Models\Menu::findOrFail($id);
        $menu->delete();
        return redirect()->route('admin.menu.index')->with('success', 'Menu deleted successfully.');
    }
}
