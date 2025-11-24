<x-admin-layout>
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Laporan Penjualan</h2>
            <p class="text-gray-500 text-sm">View and export your sales history.</p>
        </div>
        <div class="flex gap-2">
            <button onclick="exportPDF()" class="bg-pink-600 text-white px-4 py-2 rounded-lg shadow-md hover:bg-pink-700 transition flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Export PDF
            </button>
            <button onclick="exportExcel()" class="bg-green-600 text-white px-4 py-2 rounded-lg shadow-md hover:bg-green-700 transition flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Export Excel
            </button>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 mb-6 flex flex-wrap gap-4 items-end">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Date Range</label>
            <div class="flex items-center space-x-2">
                <input type="date" id="start_date" value="{{ \Carbon\Carbon::now()->startOfMonth()->format('Y-m-d') }}" class="border-gray-300 rounded-md shadow-sm focus:ring-pink-500 focus:border-pink-500 text-sm border p-2">
                <span class="text-gray-500">-</span>
                <input type="date" id="end_date" value="{{ \Carbon\Carbon::now()->format('Y-m-d') }}" class="border-gray-300 rounded-md shadow-sm focus:ring-pink-500 focus:border-pink-500 text-sm border p-2">
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Payment Status</label>
            <select class="border-gray-300 rounded-md shadow-sm focus:ring-pink-500 focus:border-pink-500 text-sm border p-2 w-40">
                <option>All Status</option>
                <option>Paid</option>
                <option>Unpaid</option>
            </select>
        </div>
        <div>
            <button class="bg-pink-600 text-white px-4 py-2 rounded-md shadow-sm hover:bg-pink-700 transition text-sm">Filter</button>
        </div>
    </div>

    <!-- Sales Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-gray-600 font-medium border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4">Order Date</th>
                        <th class="px-6 py-4">Customer Name</th>
                        <th class="px-6 py-4">Items Ordered</th>
                        <th class="px-6 py-4">Payment Method</th>
                        <th class="px-6 py-4 text-right">Amount</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach ($orders as $order)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 text-gray-500">{{ $order->Tanggal_Pemesanan->format('d M Y, H:i') }}</td>
                        <td class="px-6 py-4 font-medium text-gray-900">{{ $order->Nama_Pelanggan }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $order->jumlah }}x {{ $order->menu->Nama_Menu ?? 'Unknown Menu' }}</td>
                        <td class="px-6 py-4">
                            <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full">{{ $order->pembayaran->Metode_Pembayaran ?? 'N/A' }}</span>
                        </td>
                        <td class="px-6 py-4 text-right font-bold text-gray-900">Rp {{ number_format($order->Total_Harga, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-100">
            <!-- Pagination -->
            {{ $orders->links() }}
        </div>
    </div>

    <script>
        function exportPDF() {
            const startDate = document.getElementById('start_date').value;
            const endDate = document.getElementById('end_date').value;
            
            if (!startDate || !endDate) {
                alert('Silahkan pilih tanggal mulai dan tanggal akhir');
                return;
            }
            
            if (new Date(startDate) > new Date(endDate)) {
                alert('Tanggal mulai tidak boleh lebih besar dari tanggal akhir');
                return;
            }
            
            const url = `{{ route('admin.reports.export-pdf') }}?start_date=${startDate}&end_date=${endDate}`;
            window.open(url, '_blank');
        }
        
        function exportExcel() {
            const startDate = document.getElementById('start_date').value;
            const endDate = document.getElementById('end_date').value;
            
            if (!startDate || !endDate) {
                alert('Silahkan pilih tanggal mulai dan tanggal akhir');
                return;
            }
            
            if (new Date(startDate) > new Date(endDate)) {
                alert('Tanggal mulai tidak boleh lebih besar dari tanggal akhir');
                return;
            }
            
            const url = `{{ route('admin.reports.export-excel') }}?start_date=${startDate}&end_date=${endDate}`;
            window.location.href = url;
        }
    </script>
</x-admin-layout>
