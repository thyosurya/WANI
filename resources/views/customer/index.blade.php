<x-customer-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-bold text-xl text-pink-600 leading-tight">
                    Winalya's
                </h2>
                <p class="text-xs text-gray-500">Selamat Datang!</p>
            </div>
            <div class="flex items-center space-x-3">
                <!-- Admin Login Button -->
                <a href="{{ route('admin.dashboard') }}" class="bg-pink-600 text-white px-3 py-1.5 rounded-full text-xs font-medium hover:bg-pink-700 transition-colors flex items-center">
                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                    </svg>
                    Admin
                </a>
                <!-- User Avatar -->
                <div class="w-8 h-8 bg-gray-200 rounded-full overflow-hidden">
                    <svg class="w-full h-full text-gray-400" fill="currentColor" viewBox="0 0 24 24"><path d="M24 20.993V24H0v-2.996A14.977 14.977 0 0112.004 15c4.904 0 9.26 2.354 11.996 5.993zM16.002 8.999a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="pb-20">
        <!-- Welcome Banner -->
        <div class="px-4 py-2">
            <div class="bg-pink-500 rounded-2xl p-6 text-white shadow-lg relative overflow-hidden">
                <div class="relative z-10">
                    <h3 class="text-lg font-bold mb-1">Lapar?</h3>
                    <p class="text-sm opacity-90 mb-3">Pesan makanan favoritmu sekarang!</p>
                </div>
                <div class="absolute -right-4 -bottom-8 w-32 h-32 bg-white opacity-20 rounded-full"></div>
                <div class="absolute right-8 -top-8 w-20 h-20 bg-white opacity-10 rounded-full"></div>
            </div>
        </div>

        <!-- Category Filter -->
        <div class="px-4 mt-6">
            <h3 class="font-semibold text-gray-800 mb-3">Kategori</h3>
            <div class="flex space-x-3 overflow-x-auto pb-2 scrollbar-hide">
                <a href="{{ route('customer.index') }}" class="px-6 py-2 {{ !$kategori || $kategori === 'semua' ? 'bg-pink-500 text-white' : 'bg-white text-gray-600 border border-gray-200' }} rounded-full text-sm font-medium shadow-md whitespace-nowrap">Semua</a>
                <a href="{{ route('customer.index', ['kategori' => 'Makanan']) }}" class="px-6 py-2 {{ $kategori === 'Makanan' ? 'bg-pink-500 text-white' : 'bg-white text-gray-600 border border-gray-200' }} rounded-full text-sm font-medium whitespace-nowrap">Makanan</a>
                <a href="{{ route('customer.index', ['kategori' => 'Minuman']) }}" class="px-6 py-2 {{ $kategori === 'Minuman' ? 'bg-pink-500 text-white' : 'bg-white text-gray-600 border border-gray-200' }} rounded-full text-sm font-medium whitespace-nowrap">Minuman</a>
                <a href="{{ route('customer.index', ['kategori' => 'Snack']) }}" class="px-6 py-2 {{ $kategori === 'Snack' ? 'bg-pink-500 text-white' : 'bg-white text-gray-600 border border-gray-200' }} rounded-full text-sm font-medium whitespace-nowrap">Snack</a>
            </div>
        </div>

        <!-- Menu Grid -->
        <div class="px-4 mt-6">
            <h3 class="font-semibold text-gray-800 mb-3">Menu Populer</h3>
            <div class="grid grid-cols-2 gap-4">
                <!-- Card Item Loop -->
                @foreach ($menus as $menu)
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden flex flex-col cursor-pointer hover:shadow-md transition-shadow" onclick="window.location='{{ route('customer.menu.show', $menu->id_menu) }}'">
                    <div class="h-32 bg-gray-200 relative">
                        <img src="{{ $menu->Gambar_Menu }}" alt="{{ $menu->Nama_Menu }}" class="w-full h-full object-cover" onerror="this.src='https://images.unsplash.com/photo-1546069901-ba9599a7e63c?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60'">
                    </div>
                    <div class="p-3 flex-1 flex flex-col">
                        <h4 class="font-semibold text-gray-800 text-sm mb-1 truncate">{{ $menu->Nama_Menu }}</h4>
                        <p class="text-pink-600 font-bold text-sm mb-2">Rp {{ number_format($menu->Harga, 0, ',', '.') }}</p>
                        <div class="mt-auto">
                            <button onclick="event.stopPropagation(); addToCart({{ $menu->id_menu }}, '{{ $menu->Nama_Menu }}', {{ $menu->Harga }})" class="w-full bg-pink-600 text-white text-xs py-2 rounded-lg hover:bg-pink-700 transition">
                                Add to Cart
                            </button>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Sticky FAB -->
    <div class="fixed bottom-6 right-4 left-4 z-20 max-w-md mx-auto">
        <a href="{{ route('customer.cart') }}" class="bg-gray-900 text-white rounded-full p-4 shadow-xl flex justify-between items-center px-6 hover:bg-gray-800 transition transform hover:scale-105" id="cartFab" style="{{ ($cartCount ?? 0) > 0 ? '' : 'display: none;' }}">
            <div class="flex items-center">
                <div class="bg-pink-500 text-white text-xs font-bold rounded-full w-6 h-6 flex items-center justify-center mr-3" id="cartCount">{{ $cartCount ?? 0 }}</div>
                <span class="font-medium text-sm">Items in Cart</span>
            </div>
            <span class="font-bold text-sm" id="cartTotal">Rp {{ number_format($cartTotal ?? 0, 0, ',', '.') }}</span>
        </a>
    </div>

<script>
function addToCart(menuId, menuName, price) {
    console.log('Adding to cart:', menuId, menuName, price);
    
    fetch('{{ route('customer.cart.add') }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            menu_id: menuId,
            quantity: 1
        })
    })
    .then(response => {
        console.log('Response status:', response.status);
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        console.log('Response data:', data);
        if (data.success) {
            // Update cart count, total and show FAB
            const cartFab = document.getElementById('cartFab');
            const cartCount = document.getElementById('cartCount');
            const cartTotal = document.getElementById('cartTotal');
            
            if (cartCount) cartCount.textContent = data.cart_count;
            if (cartTotal) cartTotal.textContent = data.cart_total_formatted;
            if (cartFab) cartFab.style.display = data.cart_count > 0 ? 'flex' : 'none';
            
            // Show success message
            showNotification(data.message || 'Item berhasil ditambahkan ke keranjang', 'success');
        } else {
            showNotification('Gagal menambahkan ke keranjang', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Terjadi kesalahan: ' + error.message, 'error');
    });
}

function updateCartTotal() {
    fetch('{{ route('customer.cart.info') }}')
        .then(response => response.json())
        .then(data => {
            const cartFab = document.getElementById('cartFab');
            const cartCount = document.getElementById('cartCount');
            const cartTotal = document.getElementById('cartTotal');
            
            if (cartCount) cartCount.textContent = data.cart_count;
            if (cartTotal) cartTotal.textContent = data.cart_total_formatted;
            if (cartFab) cartFab.style.display = data.cart_count > 0 ? 'flex' : 'none';
        })
        .catch(error => {
            console.error('Error updating cart total:', error);
        });
}

function showNotification(message, type) {
    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 z-50 px-4 py-2 rounded-lg text-white ${
        type === 'success' ? 'bg-green-500' : 'bg-red-500'
    } transform transition-all duration-300 translate-x-full`;
    notification.textContent = message;
    
    document.body.appendChild(notification);
    
    // Slide in
    setTimeout(() => {
        notification.classList.remove('translate-x-full');
    }, 100);
    
    // Slide out and remove
    setTimeout(() => {
        notification.classList.add('translate-x-full');
        setTimeout(() => {
            document.body.removeChild(notification);
        }, 300);
    }, 3000);
}

// Update cart info when page loads
document.addEventListener('DOMContentLoaded', function() {
    updateCartTotal();
});
</script>
</x-customer-layout>
