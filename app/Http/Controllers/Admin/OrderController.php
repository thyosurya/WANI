<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Models\Pembayaran;
use App\Models\Menu;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $status = $request->get('status');
        $date_from = $request->get('date_from');
        $date_to = $request->get('date_to');
        
        $query = Pesanan::with(['menu', 'pembayaran']);
        
        if ($search) {
            $query->where('Nama_Pelanggan', 'LIKE', "%{$search}%")
                  ->orWhereHas('menu', function($q) use ($search) {
                      $q->where('Nama_Menu', 'LIKE', "%{$search}%");
                  });
        }
        
        if ($status) {
            $query->where('Status_Pesan', $status);
        }
        
        if ($date_from) {
            $query->whereDate('Tanggal_Pemesanan', '>=', $date_from);
        }
        
        if ($date_to) {
            $query->whereDate('Tanggal_Pemesanan', '<=', $date_to);
        }
        
        $orders = $query->orderBy('Tanggal_Pemesanan', 'desc')->paginate(20);
        
        $statuses = Pesanan::distinct()->pluck('Status_Pesan');
        
        return view('admin.orders.index', compact('orders', 'statuses', 'search', 'status', 'date_from', 'date_to'));
    }
    
    public function show($id)
    {
        $order = Pesanan::with(['menu', 'pembayaran'])->findOrFail($id);
        return view('admin.orders.show', compact('order'));
    }
    
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Pesanan Diterima,Sedang Diproses,Siap Diambil,Selesai,Dibatalkan'
        ]);
        
        $order = Pesanan::findOrFail($id);
        
        // Cek jika pesanan sudah selesai, tidak bisa diubah
        if ($order->Status_Pesan === 'Selesai') {
            return response()->json([
                'success' => false,
                'message' => 'Pesanan yang sudah selesai tidak dapat diubah statusnya'
            ], 403);
        }
        
        $order->update([
            'Status_Pesan' => $request->status
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Status pesanan berhasil diupdate'
        ]);
    }
    
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:update_status,delete',
            'order_ids' => 'required|array',
            'status' => 'required_if:action,update_status'
        ]);
        
        $orderIds = $request->order_ids;
        
        if ($request->action === 'update_status') {
            // Exclude orders that are already completed
            $updated = Pesanan::whereIn('id_pemesana', $orderIds)
                   ->where('Status_Pesan', '!=', 'Selesai')
                   ->update(['Status_Pesan' => $request->status]);
            
            $skipped = count($orderIds) - $updated;
            $message = 'Status pesanan berhasil diupdate';
            if ($skipped > 0) {
                $message .= " ($skipped pesanan yang sudah selesai dilewati)";
            }
            
            return response()->json([
                'success' => true,
                'message' => $message
            ]);
        }
        
        if ($request->action === 'delete') {
            // Prevent deletion of completed orders
            $deleted = Pesanan::whereIn('id_pemesana', $orderIds)
                   ->where('Status_Pesan', '!=', 'Selesai')
                   ->delete();
            
            $skipped = count($orderIds) - $deleted;
            $message = 'Pesanan berhasil dihapus';
            if ($skipped > 0) {
                $message .= " ($skipped pesanan yang sudah selesai tidak dapat dihapus)";
            }
            
            return response()->json([
                'success' => true,
                'message' => $message
            ]);
        }
    }
    
    public function destroy($id)
    {
        $order = Pesanan::findOrFail($id);
        
        // Cek jika pesanan sudah selesai, tidak bisa dihapus
        if ($order->Status_Pesan === 'Selesai') {
            return response()->json([
                'success' => false,
                'message' => 'Pesanan yang sudah selesai tidak dapat dihapus'
            ], 403);
        }
        
        $order->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Pesanan berhasil dihapus'
        ]);
    }
}