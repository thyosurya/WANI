<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Umkm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class SettingsController extends Controller
{
    public function index()
    {
        $umkm = Umkm::first();
        
        if (!$umkm) {
            // Create default UMKM if doesn't exist
            $umkm = Umkm::create([
                'Nama_UMKM' => 'Winalya\'s Restaurant',
                'Alamat' => 'Jl. Contoh No. 123',
                'No_Telepon' => '081234567890',
                'Email' => 'info@winalya.com',
                'Deskripsi' => 'Restaurant terbaik dengan menu lezat dan pelayanan terbaik'
            ]);
        }
        
        $settings = [
            'app_name' => config('app.name', 'Winalya\'s'),
            'timezone' => config('app.timezone', 'Asia/Jakarta'),
            'currency' => 'IDR',
            'tax_rate' => 10,
            'low_stock_threshold' => 5,
            'auto_accept_orders' => true,
            'enable_notifications' => true,
            'maintenance_mode' => false
        ];
        
        return view('admin.settings.index', compact('umkm', 'settings'));
    }
    
    public function updateUmkm(Request $request)
    {
        $request->validate([
            'Nama_UMKM' => 'required|string|max:255',
            'Alamat' => 'required|string',
            'No_Telepon' => 'required|string|max:20',
            'Email' => 'required|email|max:255',
            'Deskripsi' => 'nullable|string'
        ]);
        
        $umkm = Umkm::first();
        if (!$umkm) {
            $umkm = new Umkm();
        }
        
        $umkm->fill($request->only([
            'Nama_UMKM', 'Alamat', 'No_Telepon', 'Email', 'Deskripsi'
        ]));
        $umkm->save();
        
        return response()->json([
            'success' => true,
            'message' => 'Informasi UMKM berhasil diupdate'
        ]);
    }
    
    public function updateSettings(Request $request)
    {
        $request->validate([
            'app_name' => 'required|string|max:255',
            'timezone' => 'required|string',
            'currency' => 'required|string|max:10',
            'tax_rate' => 'required|numeric|min:0|max:100',
            'low_stock_threshold' => 'required|integer|min:1',
            'auto_accept_orders' => 'boolean',
            'enable_notifications' => 'boolean',
            'maintenance_mode' => 'boolean'
        ]);
        
        $settings = $request->only([
            'app_name', 'timezone', 'currency', 'tax_rate',
            'low_stock_threshold', 'auto_accept_orders',
            'enable_notifications', 'maintenance_mode'
        ]);
        
        // Store settings in cache or database
        foreach ($settings as $key => $value) {
            Cache::forever("setting_{$key}", $value);
        }
        
        return response()->json([
            'success' => true,
            'message' => 'Pengaturan berhasil disimpan'
        ]);
    }
    
    public function resetSettings()
    {
        // Clear all settings from cache
        $settingKeys = [
            'app_name', 'timezone', 'currency', 'tax_rate',
            'low_stock_threshold', 'auto_accept_orders',
            'enable_notifications', 'maintenance_mode'
        ];
        
        foreach ($settingKeys as $key) {
            Cache::forget("setting_{$key}");
        }
        
        return response()->json([
            'success' => true,
            'message' => 'Pengaturan berhasil direset ke default'
        ]);
    }
    
    public function exportData()
    {
        // This would typically export database data
        return response()->json([
            'success' => true,
            'message' => 'Data export akan segera dimulai',
            'download_url' => '#'
        ]);
    }
    
    public function clearCache()
    {
        Cache::flush();
        
        return response()->json([
            'success' => true,
            'message' => 'Cache berhasil dibersihkan'
        ]);
    }
}