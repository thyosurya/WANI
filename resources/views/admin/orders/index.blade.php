<x-admin-layout>
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Kelola Pesanan</h2>
        <p class="text-gray-500 text-sm">Kelola dan pantau semua pesanan pelanggan.</p>
    </div>

    <!-- Filter Section -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Cari Pesanan</label>
                <input type="text" name="search" value="{{ $search }}" placeholder="Nama pelanggan atau menu..." class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-pink-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-pink-500">
                    <option value="">Semua Status</option>
                    @foreach($statuses as $statusOption)
                    <option value="{{ $statusOption }}" {{ $status == $statusOption ? 'selected' : '' }}>{{ $statusOption }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Dari Tanggal</label>
                <input type="date" name="date_from" value="{{ $date_from }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-pink-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Sampai Tanggal</label>
                <input type="date" name="date_to" value="{{ $date_to }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-pink-500">
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full bg-pink-600 text-white px-4 py-2 rounded-lg hover:bg-pink-700 transition">
                    Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Bulk Actions -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-6">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <input type="checkbox" id="selectAll" class="rounded border-gray-300">
                <label for="selectAll" class="text-sm text-gray-600">Pilih Semua</label>
                <span id="selectedCount" class="text-sm text-gray-500">0 dipilih</span>
            </div>
            <div id="bulkActions" class="hidden flex items-center space-x-2">
                <select id="bulkStatus" class="px-3 py-1 border border-gray-300 rounded text-sm">
                    <option value="">Ubah Status</option>
                    <option value="Pesanan Diterima">Pesanan Diterima</option>
                    <option value="Sedang Diproses">Sedang Diproses</option>
                    <option value="Siap Diambil">Siap Diambil</option>
                    <option value="Selesai">Selesai</option>
                    <option value="Dibatalkan">Dibatalkan</option>
                </select>
                <button id="applyBulkStatus" class="bg-blue-600 text-white px-3 py-1 rounded text-sm hover:bg-blue-700">
                    Terapkan
                </button>
                <button id="bulkDelete" class="bg-red-600 text-white px-3 py-1 rounded text-sm hover:bg-red-700">
                    Hapus
                </button>
            </div>
        </div>
    </div>

    <!-- Orders Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <input type="checkbox" class="rounded border-gray-300">
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pelanggan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Menu</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($orders as $order)
                    <tr class="hover:bg-gray-50 {{ $order->Status_Pesan == 'Selesai' ? 'opacity-60' : '' }}">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <input type="checkbox" name="order_ids[]" value="{{ $order->id_pemesana }}" class="order-checkbox rounded border-gray-300" {{ $order->Status_Pesan == 'Selesai' ? 'disabled' : '' }}>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">#{{ $order->id_pemesana }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">{{ $order->Nama_Pelanggan }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">{{ $order->menu->Nama_Menu ?? 'Menu Dihapus' }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $order->jumlah }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            Rp {{ number_format($order->Total_Harga, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($order->Status_Pesan == 'Selesai')
                                <span class="text-xs px-3 py-1 rounded-full bg-gray-100 text-gray-800 font-medium">
                                    ✓ Selesai
                                </span>
                            @else
                                <select onchange="updateStatus({{ $order->id_pemesana }}, this.value)" class="text-xs px-2 py-1 rounded-full border-0 focus:ring-2 focus:ring-pink-500
                                    @if($order->Status_Pesan == 'Pesanan Diterima') bg-blue-100 text-blue-800
                                    @elseif($order->Status_Pesan == 'Sedang Diproses') bg-yellow-100 text-yellow-800
                                    @elseif($order->Status_Pesan == 'Siap Diambil') bg-green-100 text-green-800
                                    @else bg-red-100 text-red-800
                                    @endif">
                                    <option value="Pesanan Diterima" {{ $order->Status_Pesan == 'Pesanan Diterima' ? 'selected' : '' }}>Diterima</option>
                                    <option value="Sedang Diproses" {{ $order->Status_Pesan == 'Sedang Diproses' ? 'selected' : '' }}>Diproses</option>
                                    <option value="Siap Diambil" {{ $order->Status_Pesan == 'Siap Diambil' ? 'selected' : '' }}>Siap</option>
                                    <option value="Selesai" {{ $order->Status_Pesan == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                    <option value="Dibatalkan" {{ $order->Status_Pesan == 'Dibatalkan' ? 'selected' : '' }}>Batal</option>
                                </select>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $order->Tanggal_Pemesanan->format('d/m/Y H:i') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <a href="{{ route('admin.orders.show', $order->id_pemesana) }}" class="text-pink-600 hover:text-pink-900 mr-2">Detail</a>
                            @if($order->Status_Pesan != 'Selesai')
                                <button onclick="deleteOrder({{ $order->id_pemesana }})" class="text-red-600 hover:text-red-900">Hapus</button>
                            @else
                                <span class="text-gray-400 cursor-not-allowed" title="Pesanan yang sudah selesai tidak dapat dihapus">Hapus</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="px-6 py-4 text-center text-gray-500">Tidak ada pesanan ditemukan</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="px-6 py-3 bg-gray-50">
            {{ $orders->appends(request()->query())->links() }}
        </div>
    </div>

<script>
// Checkbox selection
document.getElementById('selectAll').addEventListener('change', function() {
    const checkboxes = document.querySelectorAll('.order-checkbox');
    checkboxes.forEach(cb => cb.checked = this.checked);
    updateSelectedCount();
});

document.querySelectorAll('.order-checkbox').forEach(cb => {
    cb.addEventListener('change', updateSelectedCount);
});

function updateSelectedCount() {
    const selected = document.querySelectorAll('.order-checkbox:checked');
    const count = selected.length;
    document.getElementById('selectedCount').textContent = count + ' dipilih';
    document.getElementById('bulkActions').classList.toggle('hidden', count === 0);
}

// Status update
function updateStatus(orderId, status) {
    fetch(`/admin/orders/${orderId}/status`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ status: status })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification(data.message, 'success');
            location.reload();
        } else {
            showNotification(data.message, 'error');
            location.reload();
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Terjadi kesalahan', 'error');
        location.reload();
    });
}

// Bulk actions
document.getElementById('applyBulkStatus').addEventListener('click', function() {
    const selected = Array.from(document.querySelectorAll('.order-checkbox:checked')).map(cb => cb.value);
    const status = document.getElementById('bulkStatus').value;
    
    if (!status || selected.length === 0) return;
    
    fetch('/admin/orders/bulk-action', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({
            action: 'update_status',
            order_ids: selected,
            status: status
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification(data.message, 'success');
            location.reload();
        }
    });
});

// Delete single order
function deleteOrder(orderId) {
    if (!confirm('Apakah Anda yakin ingin menghapus pesanan ini?')) {
        return;
    }
    
    fetch(`/admin/orders/${orderId}`, {
        method: 'DELETE',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification(data.message, 'success');
            location.reload();
        } else {
            showNotification(data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Terjadi kesalahan', 'error');
    });
}

function showNotification(message, type) {
    // Simple notification system
    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 z-50 px-4 py-2 rounded-lg text-white ${
        type === 'success' ? 'bg-green-500' : 'bg-red-500'
    }`;
    notification.textContent = message;
    document.body.appendChild(notification);
    
    setTimeout(() => {
        document.body.removeChild(notification);
    }, 3000);
}
</script>
</x-admin-layout>