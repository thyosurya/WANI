<x-admin-layout>
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Dashboard</h2>
        <p class="text-gray-500 text-sm">Overview of your restaurant performance.</p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-gray-500 text-sm font-medium">Total Income</h3>
                <span class="bg-green-100 text-green-800 text-xs font-bold px-2 py-1 rounded-full">+12%</span>
            </div>
            <p class="text-3xl font-bold text-gray-900">Rp {{ number_format($totalIncome, 0, ',', '.') }}</p>
            <p class="text-xs text-gray-400 mt-1">All time</p>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-gray-500 text-sm font-medium">Total Orders</h3>
                <span class="bg-blue-100 text-blue-800 text-xs font-bold px-2 py-1 rounded-full">+5%</span>
            </div>
            <p class="text-3xl font-bold text-gray-900">{{ $totalOrders }}</p>
            <p class="text-xs text-gray-400 mt-1">All time</p>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-gray-500 text-sm font-medium">Pending Orders</h3>
                <span class="bg-yellow-100 text-yellow-800 text-xs font-bold px-2 py-1 rounded-full">Action Needed</span>
            </div>
            <p class="text-3xl font-bold text-gray-900">{{ $pendingOrders }}</p>
            <p class="text-xs text-gray-400 mt-1">Currently preparing</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-1 gap-8">
        <!-- Recent Orders -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
            <h3 class="font-bold text-gray-800 mb-4">Recent Orders</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="text-gray-500 border-b border-gray-100">
                            <th class="pb-3 font-medium">Customer</th>
                            <th class="pb-3 font-medium">Status</th>
                            <th class="pb-3 font-medium text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($recentOrders as $order)
                        <tr>
                            <td class="py-3 text-gray-800">{{ $order->Nama_Pelanggan }}</td>
                            <td class="py-3">
                                <span class="bg-yellow-100 text-yellow-800 text-xs px-2 py-1 rounded-full">{{ $order->Status_Pesan }}</span>
                            </td>
                            <td class="py-3 text-right font-medium">Rp {{ number_format($order->Total_Harga, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <button class="w-full mt-4 text-center text-pink-600 text-sm font-medium hover:text-pink-700">View All Orders</button>
        </div>
    </div>
</x-admin-layout>
