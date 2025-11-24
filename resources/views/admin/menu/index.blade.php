<x-admin-layout>
    <!-- Success Message -->
    @if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
        {{ session('success') }}
    </div>
    @endif

    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Data Menu</h2>
            <p class="text-gray-500 text-sm">Manage your food and drink items.</p>
        </div>
        <button onclick="resetForm(); openModal()" class="bg-pink-600 text-white px-4 py-2 rounded-lg shadow-md hover:bg-pink-700 transition flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Add New Menu
        </button>
    </div>

    <!-- Menu Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-gray-600 font-medium border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4">ID</th>
                        <th class="px-6 py-4">Image</th>
                        <th class="px-6 py-4">Name</th>
                        <th class="px-6 py-4">Category</th>
                        <th class="px-6 py-4">Price</th>
                        <th class="px-6 py-4">Stock</th>
                        <th class="px-6 py-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach ($menus as $menu)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 text-gray-500">#{{ $menu->id_menu }}</td>
                        <td class="px-6 py-4">
                            <div class="w-12 h-12 bg-gray-200 rounded-lg overflow-hidden">
                                <img src="{{ $menu->Gambar_Menu }}" alt="{{ $menu->Nama_Menu }}" class="w-full h-full object-cover" onerror="this.src='https://images.unsplash.com/photo-1546069901-ba9599a7e63c?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60'">
                            </div>
                        </td>
                        <td class="px-6 py-4 font-medium text-gray-900">{{ $menu->Nama_Menu }}</td>
                        <td class="px-6 py-4">
                            <span class="bg-gray-100 text-gray-800 text-xs px-2 py-1 rounded-full">{{ $menu->kategori ?? 'Makanan' }}</span>
                        </td>
                        <td class="px-6 py-4 text-gray-600">Rp {{ number_format($menu->Harga, 0, ',', '.') }}</td>
                        <td class="px-6 py-4">
                            <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full">{{ $menu->Stok }} Available</span>
                        </td>
                        <td class="px-6 py-4 text-right space-x-2">
                            <button onclick="editMenu({{ $menu->id_menu }}, '{{ $menu->Nama_Menu }}', '{{ $menu->Deskripsi }}', {{ $menu->Harga }}, {{ $menu->Stok }}, '{{ $menu->kategori }}')" class="text-blue-600 hover:text-blue-800 font-medium">Edit</button>
                            <form action="{{ route('admin.menu.destroy', $menu->id_menu) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 font-medium" onclick="return confirm('Yakin ingin menghapus menu ini?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-100">
            <!-- Pagination Placeholder -->
            <div class="flex justify-between items-center text-sm text-gray-500">
                <span>Showing {{ $menus->count() }} entries</span>
            </div>
        </div>
    </div>

    <!-- Add Menu Modal -->
    <div id="addMenuModal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-gray-500 bg-opacity-75" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center">
            <!-- Background overlay -->
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" onclick="closeModal()"></div>

            <!-- Modal content -->
            <div class="relative inline-block bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all max-w-lg w-full mx-4">
                <form action="{{ route('admin.menu.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="bg-white px-6 pt-6 pb-4">
                        <div class="w-full">
                            <div class="text-left w-full">
                                <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4" id="modal-title">Add New Menu</h3>
                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Menu</label>
                                        <input type="text" name="Nama_Menu" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-pink-500" required>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                                        <textarea name="Deskripsi" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-pink-500" required></textarea>
                                    </div>
                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Harga</label>
                                            <input type="number" name="Harga" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-pink-500" required>
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Stok</label>
                                            <input type="number" name="Stok" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-pink-500" required>
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                                        <select name="kategori" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-pink-500" required>
                                            <option value="Makanan">Makanan</option>
                                            <option value="Minuman">Minuman</option>
                                            <option value="Snack">Snack</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Gambar Menu</label>
                                        <div id="upload-area" class="flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-lg hover:border-pink-400 transition-colors cursor-pointer" onclick="document.getElementById('file-upload').click()">
                                            <div id="upload-content" class="space-y-1 text-center">
                                                <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                                </svg>
                                                <div class="text-sm text-gray-600">
                                                    <span class="font-medium text-pink-600 hover:text-pink-500 cursor-pointer">Upload a file</span>
                                                    <span class="pl-1">or drag and drop</span>
                                                </div>
                                                <p class="text-xs text-gray-500">PNG, JPG, GIF up to 10MB</p>
                                            </div>
                                            <div id="image-preview" class="hidden">
                                                <img id="preview-img" class="max-h-32 rounded-lg mx-auto" alt="Preview">
                                                <p id="file-name" class="text-xs text-green-600 mt-2 text-center"></p>
                                                <button type="button" onclick="removeImage()" class="mt-2 text-xs text-red-600 hover:text-red-800">Hapus Gambar</button>
                                            </div>
                                        </div>
                                        <input id="file-upload" name="Gambar_Menu" type="file" class="hidden" accept="image/*" onchange="previewImage(this)">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-6 py-4 flex flex-row-reverse space-x-reverse space-x-3">
                        <button type="submit" class="bg-pink-600 text-white px-4 py-2 rounded-lg hover:bg-pink-700 focus:outline-none focus:ring-2 focus:ring-pink-500">
                            Save
                        </button>
                        <button type="button" onclick="closeModal()" class="bg-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500">
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

<script>
function openModal() {
    document.getElementById('addMenuModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden'; // Prevent background scroll
}

function closeModal() {
    document.getElementById('addMenuModal').classList.add('hidden');
    document.body.style.overflow = 'auto'; // Restore scroll
}

function editMenu(id, nama, deskripsi, harga, stok, kategori) {
    // Fill form with current data
    document.querySelector('input[name="Nama_Menu"]').value = nama;
    document.querySelector('textarea[name="Deskripsi"]').value = deskripsi;
    document.querySelector('input[name="Harga"]').value = harga;
    document.querySelector('input[name="Stok"]').value = stok;
    document.querySelector('select[name="kategori"]').value = kategori;
    
    // Change form action to update
    const form = document.querySelector('#addMenuModal form');
    form.action = `/admin/menu/${id}`;
    
    // Add method spoofing for PUT
    let methodInput = form.querySelector('input[name="_method"]');
    if (!methodInput) {
        methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        form.appendChild(methodInput);
    }
    methodInput.value = 'PUT';
    
    // Change modal title
    document.querySelector('#modal-title').textContent = 'Edit Menu';
    
    // Show modal
    openModal();
}

// Reset form when adding new menu
function resetForm() {
    const form = document.querySelector('#addMenuModal form');
    form.reset();
    form.action = '{{ route("admin.menu.store") }}';
    
    // Remove method spoofing
    const methodInput = form.querySelector('input[name="_method"]');
    if (methodInput) {
        methodInput.remove();
    }
    
    // Reset modal title
    document.querySelector('#modal-title').textContent = 'Add New Menu';
    
    // Reset image preview
    removeImage();
}

// Preview uploaded image
function previewImage(input) {
    const uploadContent = document.getElementById('upload-content');
    const imagePreview = document.getElementById('image-preview');
    const previewImg = document.getElementById('preview-img');
    const fileName = document.getElementById('file-name');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            previewImg.src = e.target.result;
            fileName.textContent = 'File dipilih: ' + input.files[0].name;
            uploadContent.classList.add('hidden');
            imagePreview.classList.remove('hidden');
        };
        
        reader.readAsDataURL(input.files[0]);
    }
}

// Remove image preview
function removeImage() {
    const uploadContent = document.getElementById('upload-content');
    const imagePreview = document.getElementById('image-preview');
    const fileInput = document.getElementById('file-upload');
    
    uploadContent.classList.remove('hidden');
    imagePreview.classList.add('hidden');
    fileInput.value = '';
}

// Auto-hide success messages
document.addEventListener('DOMContentLoaded', function() {
    const successAlert = document.querySelector('.bg-green-100');
    if (successAlert) {
        setTimeout(() => {
            successAlert.style.display = 'none';
        }, 5000);
    }
});

// Close modal when clicking outside
document.addEventListener('click', function(event) {
    const modal = document.getElementById('addMenuModal');
    const modalContent = modal.querySelector('.relative');
    
    if (event.target === modal && !modalContent.contains(event.target)) {
        closeModal();
    }
});

// Close modal with Escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeModal();
    }
});
</script>
</x-admin-layout>
