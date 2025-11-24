<x-customer-layout>
    <div class="min-h-screen bg-gray-50 flex flex-col items-center justify-center p-6 text-center">
        
        @if($recentOrder['payment_method'] === 'qris')
        <div class="bg-white p-8 rounded-2xl shadow-lg w-full max-w-sm mb-8">
            <h2 class="text-xl font-bold text-gray-900 mb-2">Pembayaran QRIS</h2>
            <p class="text-sm text-gray-500 mb-6">Scan QR Code di bawah ini untuk membayar</p>
            
            <div class="bg-gray-100 p-4 rounded-xl mb-4 inline-block">
                <!-- QR Code Placeholder -->
                <div class="w-48 h-48 bg-white flex items-center justify-center">
                    <svg class="w-32 h-32 text-gray-800" fill="currentColor" viewBox="0 0 24 24"><path d="M3 3h6v6H3V3zm2 2v2h2V5H5zm8-2h6v6h-6V3zm2 2v2h2V5h-2zM3 11h6v6H3v-6zm2 2v2h2v-2H5zm13-4h2v2h-2V9zm-3 10h2v2h-2v-2zm2-2h2v2h-2v-2zm-2-2h2v2h-2v-2zm-2 2h2v2h-2v-2zm2 2h2v2h-2v-2zm-2-2h2v2h-2v-2zM11 9h2v2h-2V9zm2 2h2v2h-2v-2zm-2 2h2v2h-2v-2z"/></svg>
                </div>
            </div>
            
            <p class="font-mono text-lg font-bold text-gray-800 tracking-wider">ID: TRX-{{ implode('-', $recentOrder['ids']) }}</p>
            <p class="text-pink-600 font-bold text-xl mt-2">Rp {{ number_format($recentOrder['total'], 0, ',', '.') }}</p>
        </div>
        @else
        <div class="bg-white p-8 rounded-2xl shadow-lg w-full max-w-sm mb-8">
            <h2 class="text-xl font-bold text-gray-900 mb-2">Pembayaran Tunai</h2>
            <p class="text-sm text-gray-500 mb-6">Silakan bayar di kasir dengan menunjukkan ID pesanan</p>
            
            <div class="bg-gray-100 p-8 rounded-xl mb-4">
                <p class="font-mono text-3xl font-bold text-gray-800 tracking-wider">{{ implode('-', array_slice($recentOrder['ids'], 0, 2)) }}</p>
            </div>
            
            <p class="text-pink-600 font-bold text-xl mt-2">Rp {{ number_format($recentOrder['total'], 0, ',', '.') }}</p>
        </div>
        @endif

        <div class="w-full max-w-sm">
            <h3 class="font-semibold text-gray-800 mb-2 text-left">Pesanan atas nama:</h3>
            <p class="font-bold text-pink-600 mb-4 text-left">{{ $recentOrder['customer_name'] }}</p>
            
            <h3 class="font-semibold text-gray-800 mb-4 text-left">Status Pesanan</h3>
            
            <div class="relative pl-8 border-l-2 border-gray-200 space-y-8 text-left">
                <div class="relative">
                    <div class="absolute -left-[33px] bg-green-500 h-4 w-4 rounded-full border-4 border-white shadow-sm"></div>
                    <h4 class="font-bold text-gray-900 text-sm">Pesanan Diterima</h4>
                    <p class="text-xs text-gray-500">{{ now()->format('H:i') }}</p>
                </div>
                <div class="relative">
                    <div class="absolute -left-[33px] bg-pink-500 h-4 w-4 rounded-full border-4 border-white shadow-sm animate-pulse"></div>
                    <h4 class="font-bold text-gray-900 text-sm">Sedang Disiapkan</h4>
                    <p class="text-xs text-gray-500">Pesanan sedang diproses</p>
                </div>
                <div class="relative opacity-50">
                    <div class="absolute -left-[33px] bg-gray-300 h-4 w-4 rounded-full border-4 border-white shadow-sm"></div>
                    <h4 class="font-bold text-gray-900 text-sm">Pesanan Selesai</h4>
                    <p class="text-xs text-gray-500">Siap diantar / diambil</p>
                </div>
            </div>
        </div>

        <div class="mt-12 w-full max-w-sm">
            <a href="{{ route('customer.index') }}" class="block w-full bg-white border border-gray-300 text-gray-700 font-bold py-3 rounded-xl shadow-sm text-center hover:bg-gray-50 transition">
                Kembali ke Menu
            </a>
        </div>
    </div>
</x-customer-layout>
