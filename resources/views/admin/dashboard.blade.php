@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">
    <div class="rounded-3xl bg-white p-6 shadow-xl">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-3xl font-bold text-slate-900">Dashboard Admin</h1>
                <p class="mt-2 text-sm text-slate-500">Kelola produk dengan tampilan bersih dan edit langsung lewat kartu.</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="/admin/orders" class="inline-flex items-center justify-center rounded-full bg-green-600 px-5 py-3 text-sm font-semibold text-white shadow-sm hover:bg-green-700 transition">
                    📋 Riwayat Pesanan
                </a>
                <a href="/admin/products/create?from=dashboard" class="inline-flex items-center justify-center rounded-full bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-sm hover:bg-blue-700 transition">
                    + Tambah Produk
                </a>
                <a href="/admin/products" class="inline-flex items-center justify-center rounded-full bg-slate-100 px-5 py-3 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-200 transition">
                    Kelola Produk
                </a>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="rounded-3xl bg-emerald-50 border border-emerald-200 p-4 text-sm text-emerald-700 shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="rounded-3xl bg-gradient-to-r from-sky-100 via-white to-blue-100 p-6 shadow-xl">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-slate-900">Produk Anda</h2>
                <p class="text-sm text-slate-500 mt-1">Klik kartu produk untuk langsung mengedit, atau gunakan tombol edit.</p>
            </div>
        </div>
    </div>

    @php
        $products = DB::table('products')->get();
        if ($products->count() === 0) {
            $products = collect([
                (object) ['id' => 1, 'name' => 'Sticker Bubble Blue', 'category' => 'stiker', 'price' => 15000, 'stock' => 10, 'image' => 'https://via.placeholder.com/300x240?text=Stiker', 'description' => 'Sticker lucu dengan desain bubble'],
                (object) ['id' => 2, 'name' => 'Handmade Craft Charm', 'category' => 'handmade craft', 'price' => 42000, 'stock' => 5, 'image' => 'https://via.placeholder.com/300x240?text=Handmade+Craft', 'description' => 'Aksesoris handmade craft penuh warna'],
                (object) ['id' => 3, 'name' => 'Minimal Keychain', 'category' => 'keychain', 'price' => 22000, 'stock' => 15, 'image' => 'https://via.placeholder.com/300x240?text=Keychain', 'description' => 'Keychain simple bergaya bubble'],
                (object) ['id' => 4, 'name' => 'Gelang Biru Bubble', 'category' => 'gelang', 'price' => 38000, 'stock' => 8, 'image' => 'https://via.placeholder.com/300x240?text=Gelang', 'description' => 'Gelang cantik dengan kombinasi warna biru'],
                (object) ['id' => 5, 'name' => 'Kalung Charm', 'category' => 'kalung', 'price' => 47000, 'stock' => 6, 'image' => 'https://via.placeholder.com/300x240?text=Kalung', 'description' => 'Kalung elegan dengan charm unik'],
            ]);
        }
    @endphp

    <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-3 mt-4">
        @foreach ($products as $product)
            @php
                $category = 'Pernak-pernik';
                if (isset($product->category) && $product->category !== null) {
                    $category = ucfirst($product->category);
                } elseif (isset($product->category_id)) {
                    $categoryMap = [
                        1 => 'Stiker',
                        2 => 'Handmade Craft',
                        3 => 'Keychain',
                        4 => 'Gelang',
                        5 => 'Kalung',
                    ];
                    $category = $categoryMap[$product->category_id] ?? 'Pernak-pernik';
                }
                $stock = $product->stock ?? 0;
                $imageUrl = $product->image ?? 'https://via.placeholder.com/300x240?text=No+Image';
                if ($imageUrl && !\Illuminate\Support\Str::startsWith($imageUrl, ['http://', 'https://'])) {
                    $imageUrl = \Illuminate\Support\Facades\Storage::url($imageUrl);
                }
            @endphp

            <div data-product-id="{{ $product->id }}"
                 data-product-name="{{ e($product->name) }}"
                 data-product-category="{{ e($category) }}"
                 data-product-price="{{ $product->price }}"
                 data-product-stock="{{ $stock }}"
                 data-product-description="{{ e($product->description ?? '') }}"
                 data-product-image="{{ e($product->image ?? '') }}"
                 onclick="openEditFromCard(this)"
                 class="product-card group cursor-pointer bg-white rounded-[30px] shadow-lg overflow-hidden border border-slate-200 transition hover:-translate-y-1 hover:border-blue-200">
                <div class="relative overflow-hidden h-52">
                    <img src="{{ $imageUrl }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                    <span class="absolute top-4 left-4 inline-flex rounded-full bg-white/90 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.25em] text-blue-600 shadow-sm">{{ $category }}</span>
                    <button type="button" onclick="event.stopPropagation(); openEditFromCard(this.closest('.product-card'))"
                        class="absolute top-4 right-4 inline-flex items-center justify-center rounded-full bg-yellow-500 hover:bg-yellow-600 px-3 py-2 text-xs font-semibold text-white shadow-sm transition">
                        ✏️ Edit
                    </button>
                    <form action="/admin/products/{{ $product->id }}" method="POST" class="absolute top-4 right-20 inline-flex delete-product-form">
                        @csrf
                        @method('DELETE')
                        <input type="hidden" name="from" value="dashboard">
                        <button type="submit" onclick="event.stopPropagation()" class="inline-flex items-center justify-center rounded-full bg-red-500 hover:bg-red-600 px-3 py-2 text-xs font-semibold text-white shadow-sm transition">
                            🗑️ Hapus
                        </button>
                    </form>
                </div>
                <div class="p-5">
                    <h3 class="text-lg font-semibold text-slate-900">{{ $product->name }}</h3>
                    <p class="mt-2 text-blue-600 font-bold text-xl">Rp {{ number_format($product->price) }}</p>
                    <div class="mt-3 flex items-center justify-between text-xs uppercase tracking-[0.2em] text-slate-500">
                        <span>{{ $category }}</span>
                        <span>Stok: {{ $stock }}</span>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

<!-- Edit Product Modal -->
<div id="editModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-3xl shadow-xl max-w-4xl w-full max-h-[90vh] overflow-y-auto">
            <div class="p-6 border-b border-slate-200">
                <div class="flex items-center justify-between">
                    <h3 class="text-xl font-bold text-slate-900">Edit Produk</h3>
                    <button onclick="closeEditModal()" class="text-slate-400 hover:text-slate-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>
            
            <form id="editForm" action="" method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
                @csrf
                @method('PUT')
                <input type="hidden" name="from" value="dashboard">
                
                <div class="grid gap-6 lg:grid-cols-2">
                    <!-- Form Section -->
                    <div class="space-y-6">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Nama Produk</label>
                            <input type="text" name="name" id="editName" required
                                class="w-full border border-slate-300 bg-white px-4 py-3 rounded-3xl shadow-sm focus:border-blue-500 focus:ring-blue-200 focus:ring-2 outline-none">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Kategori</label>
                            <select name="category" id="editCategory" required class="w-full border border-slate-300 bg-white px-4 py-3 rounded-3xl shadow-sm focus:border-blue-500 focus:ring-blue-200 focus:ring-2 outline-none">
                                <option value="stiker">Stiker</option>
                                <option value="handmade craft">Handmade Craft</option>
                                <option value="keychain">Keychain</option>
                                <option value="gelang">Gelang</option>
                                <option value="kalung">Kalung</option>
                            </select>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">Harga (Rp)</label>
                                <input type="number" name="price" id="editPrice" required min="1"
                                    class="w-full border border-slate-300 bg-white px-4 py-3 rounded-3xl shadow-sm focus:border-blue-500 focus:ring-blue-200 focus:ring-2 outline-none">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">Stok</label>
                                <input type="number" name="stock" id="editStock" required min="0"
                                    class="w-full border border-slate-300 bg-white px-4 py-3 rounded-3xl shadow-sm focus:border-blue-500 focus:ring-blue-200 focus:ring-2 outline-none">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Deskripsi</label>
                            <textarea name="description" id="editDescription"
                                class="w-full border border-slate-300 bg-white px-4 py-3 rounded-3xl shadow-sm focus:border-blue-500 focus:ring-blue-200 focus:ring-2 outline-none h-24"></textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Gambar Produk</label>
                            <input type="file" name="image" id="editImage" accept="image/*"
                                class="w-full border border-slate-300 bg-white px-4 py-3 rounded-3xl shadow-sm focus:border-blue-500 focus:ring-blue-200 focus:ring-2 outline-none">
                            <p class="text-xs text-slate-500 mt-1">Format: JPG, PNG, GIF (Max 2MB)</p>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Image URL</label>
                            <input type="text" name="image_url" id="editImageUrl" placeholder="Tempel copy image location di sini"
                                class="w-full border border-slate-300 bg-white px-4 py-3 rounded-3xl shadow-sm focus:border-blue-500 focus:ring-blue-200 focus:ring-2 outline-none">
                            <p class="text-xs text-slate-500 mt-1">Jika ingin pakai link gambar, tempelkan URL di sini.</p>
                        </div>
                    </div>

                    <!-- Preview Section -->
                    <div class="space-y-4">
                        <p class="text-sm font-semibold text-slate-700">Preview:</p>
                        <div class="product-preview bg-white rounded-[30px] shadow-lg overflow-hidden border-2 border-dashed border-slate-200">
                            <div class="relative overflow-hidden bg-slate-100 h-52 flex items-center justify-center">
                                <img id="editPreviewImage" src="" alt="Preview" class="w-full h-52 object-cover">
                                <span id="editPreviewCategory" class="absolute top-4 left-4 inline-flex rounded-full bg-white/90 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.25em] text-blue-600 shadow-sm"></span>
                            </div>
                            <div class="p-4">
                                <h2 id="editPreviewName" class="text-base font-semibold text-slate-900"></h2>
                                <p id="editPreviewPrice" class="mt-2 text-blue-600 font-bold text-lg"></p>
                                <p id="editPreviewStock" class="text-xs uppercase tracking-[0.2em] text-slate-400 mt-2"></p>
                                <p id="editPreviewDescription" class="text-xs text-slate-600 mt-3"></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex gap-3 pt-6 border-t border-slate-200">
                    <button type="submit" class="flex-1 rounded-full bg-blue-600 px-4 py-3 text-sm font-semibold text-white shadow-sm hover:bg-blue-700 transition">
                        ✓ Perbarui Produk
                    </button>
                    <button type="button" onclick="closeEditModal()" class="flex-1 rounded-full border border-slate-300 px-4 py-3 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-100 transition">
                        Batal
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openEditFromCard(card) {
    editProduct(
        card.dataset.productId,
        card.dataset.productName,
        card.dataset.productCategory,
        card.dataset.productPrice,
        card.dataset.productStock,
        card.dataset.productDescription,
        card.dataset.productImage
    );
}

function editProduct(id, name, category, price, stock, description, image) {
    document.getElementById('editForm').action = `/admin/products/${id}`;
    document.getElementById('editName').value = name || '';
    document.getElementById('editCategory').value = category || '';
    document.getElementById('editPrice').value = price || 0;
    document.getElementById('editStock').value = stock || 0;
    document.getElementById('editDescription').value = description || '';
    document.getElementById('editImage').value = '';
    document.getElementById('editImageUrl').value = image || '';

    const previewImage = document.getElementById('editPreviewImage');
    const imageSrc = image ? (image.startsWith('http') ? image : `/storage/${image}`) : 'https://via.placeholder.com/300x240';
    previewImage.src = imageSrc;
    document.getElementById('editPreviewCategory').textContent = category ? category.charAt(0).toUpperCase() + category.slice(1) : 'Kategori';

    updatePreview();
    document.getElementById('editModal').classList.remove('hidden');
}

function closeEditModal() {
    document.getElementById('editModal').classList.add('hidden');
}

function updatePreview() {
    const name = document.getElementById('editName').value;
    const category = document.getElementById('editCategory').value;
    const price = document.getElementById('editPrice').value;
    const stock = document.getElementById('editStock').value;
    const description = document.getElementById('editDescription').value;
    const imageUrl = document.getElementById('editImageUrl').value.trim();
    const previewImage = document.getElementById('editPreviewImage');

    document.getElementById('editPreviewName').textContent = name || 'Nama Produk';
    document.getElementById('editPreviewCategory').textContent = category ? category.charAt(0).toUpperCase() + category.slice(1) : 'Kategori';
    document.getElementById('editPreviewPrice').textContent = 'Rp ' + (price ? parseInt(price).toLocaleString('id-ID') : '0');
    document.getElementById('editPreviewStock').textContent = 'Stok: ' + (stock || '0');
    document.getElementById('editPreviewDescription').textContent = description || 'Deskripsi produk akan tampil di sini';

    if (!document.getElementById('editImage').files.length && imageUrl) {
        previewImage.src = imageUrl;
    }
}

// Real-time preview updates
document.getElementById('editName').addEventListener('input', updatePreview);
document.getElementById('editCategory').addEventListener('change', updatePreview);
document.getElementById('editPrice').addEventListener('input', updatePreview);
document.getElementById('editStock').addEventListener('input', updatePreview);
document.getElementById('editDescription').addEventListener('input', updatePreview);

document.getElementById('editImage').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(event) {
            document.getElementById('editPreviewImage').src = event.target.result;
        };
        reader.readAsDataURL(file);
        document.getElementById('editImageUrl').value = '';
    }
});

document.getElementById('editImageUrl').addEventListener('input', function() {
    if (!document.getElementById('editImage').files.length) {
        const url = this.value.trim();
        if (url) {
            document.getElementById('editPreviewImage').src = url;
        }
    }
});

document.getElementById('editImageUrl').addEventListener('paste', function() {
    setTimeout(updatePreview, 50);
});

// Close modal when clicking outside
document.getElementById('editModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeEditModal();
    }
});

const deleteModal = document.createElement('div');
deleteModal.id = 'deleteModal';
deleteModal.className = 'fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/70 p-4';
deleteModal.innerHTML = `
    <div class="max-w-md w-full rounded-[36px] bg-white shadow-2xl overflow-hidden">
        <div class="p-6">
            <h3 class="text-xl font-semibold text-slate-900">Hapus Produk</h3>
            <p class="mt-3 text-sm text-slate-500">Apakah kamu yakin ingin menghapus produk ini? Tindakan ini tidak bisa dibatalkan.</p>
            <div class="mt-6 flex gap-3">
                <button id="confirmDeleteBtn" type="button" class="flex-1 rounded-full bg-red-600 px-4 py-3 text-sm font-semibold text-white shadow-sm hover:bg-red-700 transition">Ya, hapus</button>
                <button id="cancelDeleteBtn" type="button" class="flex-1 rounded-full border border-slate-300 px-4 py-3 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-100 transition">Batal</button>
            </div>
        </div>
    </div>
`;
document.body.appendChild(deleteModal);

let pendingDeleteForm = null;
const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
const cancelDeleteBtn = document.getElementById('cancelDeleteBtn');

function closeDeleteModal() {
    pendingDeleteForm = null;
    deleteModal.classList.add('hidden');
    deleteModal.classList.remove('flex');
}

function openDeleteModal(form) {
    pendingDeleteForm = form;
    deleteModal.classList.remove('hidden');
    deleteModal.classList.add('flex');
}

document.querySelectorAll('.delete-product-form').forEach(form => {
    form.addEventListener('submit', function (event) {
        event.preventDefault();
        event.stopPropagation();
        openDeleteModal(this);
    });
});

confirmDeleteBtn.addEventListener('click', function () {
    if (pendingDeleteForm) {
        pendingDeleteForm.submit();
    }
});

cancelDeleteBtn.addEventListener('click', closeDeleteModal);

deleteModal.addEventListener('click', function (event) {
    if (event.target === deleteModal) {
        closeDeleteModal();
    }
});
</script>

@endsection