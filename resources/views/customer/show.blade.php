<x-customer-layout>
    <div class="relative">
        <!-- Hero Image -->
        <div class="h-72 bg-gray-200 w-full relative">
            <img src="{{ $menu->Gambar_Menu }}" alt="{{ $menu->Nama_Menu }}" class="w-full h-full object-cover" onerror="this.src='https://images.unsplash.com/photo-1546069901-ba9599a7e63c?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60'">
            <a href="{{ route('customer.index') }}" class="absolute top-4 left-4 bg-white/80 backdrop-blur-sm p-2 rounded-full shadow-sm text-gray-800">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            </a>
        </div>

        <!-- Content -->
        <div class="bg-white -mt-6 rounded-t-3xl relative z-10 px-6 pt-8 pb-24 min-h-[50vh]">
            <div class="flex justify-between items-start mb-2">
                <h1 class="text-2xl font-bold text-gray-900">{{ $menu->Nama_Menu }}</h1>
                <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded-full">Available</span>
            </div>
            
            <p class="text-2xl font-bold text-pink-600 mb-6">Rp {{ number_format($menu->Harga, 0, ',', '.') }}</p>

            <div class="mb-6">
                <h3 class="text-sm font-semibold text-gray-900 mb-2">Deskripsi</h3>
                <p class="text-gray-500 text-sm leading-relaxed">
                    {{ $menu->Deskripsi }}
                </p>
            </div>

            <div class="mb-6">
                <h3 class="text-sm font-semibold text-gray-900 mb-2">Stok</h3>
                <p class="text-gray-700 font-medium">{{ $menu->Stok }} Porsi</p>
            </div>
        </div>

        <!-- Bottom Action -->
        <div class="fixed bottom-0 left-0 right-0 bg-white border-t border-gray-100 p-4 max-w-md mx-auto z-20">
            <div class="flex items-center justify-between gap-4">
                <div class="flex items-center border border-gray-200 rounded-lg p-1">
                    <button onclick="changeQuantity(-1)" class="w-8 h-8 flex items-center justify-center text-gray-500 hover:bg-gray-100 rounded">-</button>
                    <span id="quantity" class="w-8 text-center font-medium text-gray-900">1</span>
                    <button onclick="changeQuantity(1)" class="w-8 h-8 flex items-center justify-center text-gray-500 hover:bg-gray-100 rounded">+</button>
                </div>
                <button onclick="addToCartWithQuantity()" class="flex-1 bg-pink-600 text-white font-bold py-3 px-4 rounded-xl shadow-lg hover:bg-pink-700 transition">
                    Tambah Pesanan
                </button>
            </div>
        </div>

<script>
let quantity = 1;

function changeQuantity(change) {
    quantity = Math.max(1, quantity + change);
    document.getElementById('quantity').textContent = quantity;
}

function addToCartWithQuantity() {
    fetch('{{ route('customer.cart.add') }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            menu_id: {{ $menu->id_menu }},
            quantity: quantity
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification(data.message, 'success');
            // Redirect to cart or back to menu
            setTimeout(() => {
                window.location.href = '{{ route('customer.cart') }}';
            }, 1000);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Terjadi kesalahan', 'error');
    });
}

function showNotification(message, type) {
    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 z-50 px-4 py-2 rounded-lg text-white ${
        type === 'success' ? 'bg-green-500' : 'bg-red-500'
    } transform transition-all duration-300 translate-x-full`;
    notification.textContent = message;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.classList.remove('translate-x-full');
    }, 100);
    
    setTimeout(() => {
        notification.classList.add('translate-x-full');
        setTimeout(() => {
            document.body.removeChild(notification);
        }, 300);
    }, 3000);
}
</script>
    </div>
</x-customer-layout>
