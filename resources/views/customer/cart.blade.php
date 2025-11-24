<x-customer-layout>
    <x-slot name="header">
        <div class="flex items-center">
            <a href="{{ route('customer.index') }}" class="mr-4 text-gray-500">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            </a>
            <h2 class="font-bold text-lg text-gray-900">Keranjang Pesanan</h2>
        </div>
    </x-slot>

    <div class="px-4 py-6 pb-32">
        <!-- Cart Items -->
        <div class="space-y-4 mb-8">
            @if(empty($cart))
                <div class="text-center py-8">
                    <p class="text-gray-500">Keranjang kosong</p>
                    <a href="{{ route('customer.index') }}" class="text-pink-600 underline mt-2 inline-block">Mulai Belanja</a>
                </div>
            @else
                @foreach($cart as $key => $item)
                <div class="flex bg-white p-3 rounded-xl shadow-sm border border-gray-100" id="cart-item-{{ $key }}">
                    <div class="w-20 h-20 bg-gray-200 rounded-lg overflow-hidden shrink-0">
                        <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover">
                    </div>
                    <div class="ml-4 flex-1 flex flex-col justify-between">
                        <div>
                            <h4 class="font-semibold text-gray-800 text-sm">{{ $item['name'] }}</h4>
                            <p class="text-pink-600 font-bold text-sm">Rp {{ number_format($item['price'], 0, ',', '.') }}</p>
                        </div>
                        <div class="flex justify-between items-center mt-2">
                            <div class="flex items-center border border-gray-200 rounded-md">
                                <button onclick="updateCart('{{ $key }}', 'decrease')" class="w-6 h-6 flex items-center justify-center text-gray-500 text-xs hover:bg-gray-100">-</button>
                                <span class="w-6 text-center font-medium text-gray-900 text-xs quantity-{{ $key }}">{{ $item['quantity'] }}</span>
                                <button onclick="updateCart('{{ $key }}', 'increase')" class="w-6 h-6 flex items-center justify-center text-gray-500 text-xs hover:bg-gray-100">+</button>
                            </div>
                            <button onclick="updateCart('{{ $key }}', 'remove')" class="text-red-500 text-xs hover:text-red-700">Hapus</button>
                        </div>
                    </div>
                </div>
                @endforeach
            @endif
        </div>

        @if(!empty($cart))
        <!-- Checkout Form -->
        <form id="checkoutForm" action="{{ route('customer.checkout') }}" method="POST">
            @csrf
            <!-- Customer Details -->
            <div class="mb-6">
                <h3 class="font-semibold text-gray-800 mb-3">Data Pemesan</h3>
                <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Pelanggan</label>
                    <input type="text" name="customer_name" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-pink-500 focus:ring focus:ring-pink-200 focus:ring-opacity-50 text-sm" placeholder="Masukkan nama anda" required>
                </div>
            </div>

            <!-- Payment Method -->
            <div class="mb-6">
                <h3 class="font-semibold text-gray-800 mb-3">Metode Pembayaran</h3>
                <div class="grid grid-cols-2 gap-3">
                    <label class="cursor-pointer">
                        <input type="radio" name="payment_method" value="qris" class="peer sr-only" checked>
                        <div class="bg-white p-3 rounded-xl border border-gray-200 peer-checked:border-pink-500 peer-checked:bg-pink-50 transition text-center">
                            <span class="block font-semibold text-sm text-gray-800">QRIS</span>
                            <span class="text-xs text-gray-500">Scan & Pay</span>
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="payment_method" value="tunai" class="peer sr-only">
                        <div class="bg-white p-3 rounded-xl border border-gray-200 peer-checked:border-pink-500 peer-checked:bg-pink-50 transition text-center">
                            <span class="block font-semibold text-sm text-gray-800">Tunai</span>
                            <span class="text-xs text-gray-500">Bayar di Kasir</span>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Summary -->
            <div class="border-t border-gray-100 pt-4">
                <div class="flex justify-between mb-2">
                    <span class="text-gray-600 text-sm">Subtotal</span>
                    <span class="font-medium text-gray-900 text-sm" id="subtotal">Rp {{ number_format($cartTotal, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between mb-4">
                    <span class="text-gray-600 text-sm">Pajak (10%)</span>
                    <span class="font-medium text-gray-900 text-sm">Rp {{ number_format($cartTotal * 0.1, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="font-bold text-gray-900">Total Harga</span>
                    <span class="font-bold text-xl text-pink-600" id="total">Rp {{ number_format($cartTotal * 1.1, 0, ',', '.') }}</span>
                </div>
            </div>
        </form>
        @endif
    </div>

    @if(!empty($cart))
    <!-- Bottom Button -->
    <div class="fixed bottom-0 left-0 right-0 bg-white border-t border-gray-100 p-4 max-w-md mx-auto z-20">
        <button onclick="document.getElementById('checkoutForm').submit()" class="w-full bg-gray-900 text-white font-bold py-3 rounded-xl shadow-lg hover:bg-gray-800 transition">
            Konfirmasi Pesanan
        </button>
    </div>
    @endif

<script>
function updateCart(cartKey, action) {
    fetch('{{ route('customer.cart.update') }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            cart_key: cartKey,
            action: action
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            if (action === 'remove') {
                document.getElementById('cart-item-' + cartKey).remove();
            } else {
                // Update quantity display and totals
                location.reload(); // Simple reload for now
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
    });
}
</script>
</x-customer-layout>
