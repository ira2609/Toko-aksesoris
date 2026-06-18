@extends('layouts.app')

@section('content')

<div class="max-w-6xl mx-auto space-y-6">
    <div class="rounded-3xl bg-white p-6 shadow-xl">
        <h1 class="text-3xl font-bold text-slate-900">{{ isset($product->id) && $product->id ? 'Edit Produk' : 'Tambah Produk' }}</h1>
        <p class="mt-2 text-sm text-slate-500">Isi semua data produk untuk {{ isset($product->id) && $product->id ? 'memperbarui' : 'menambahkan' }} produk. Lihat preview di sebelah kanan.</p>
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
        <!-- FORM SECTION -->
        <div class="rounded-3xl bg-white p-6 shadow-xl">
            <form action="{{ isset($product->id) && $product->id ? '/admin/products/' . $product->id : '/admin/products' }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @if(request('from'))
                    <input type="hidden" name="from" value="{{ request('from') }}">
                @endif
                @if(isset($product->id) && $product->id)
                    @method('PUT')
                @endif

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Nama Produk</label>
                    <input type="text" name="name" id="productName" value="{{ $product->name ?? '' }}" placeholder="Contoh: Gelang Biru Bubble" required
                        class="w-full border border-slate-300 bg-white px-4 py-3 rounded-3xl shadow-sm focus:border-blue-500 focus:ring-blue-200 focus:ring-2 outline-none">
                </div>

                @php
                    $selectedCategory = '';
                    if (isset($product->category) && $product->category !== null) {
                        $selectedCategory = $product->category;
                    } elseif (isset($product->category_id)) {
                        $categoryMap = [
                            1 => 'stiker',
                            2 => 'handmade craft',
                            3 => 'keychain',
                            4 => 'gelang',
                            5 => 'kalung',
                        ];
                        $selectedCategory = $categoryMap[$product->category_id] ?? '';
                    }
                @endphp
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Kategori</label>
                    <select name="category" id="productCategory" required class="w-full border border-slate-300 bg-white px-4 py-3 rounded-3xl shadow-sm focus:border-blue-500 focus:ring-blue-200 focus:ring-2 outline-none">
                        <option value="" {{ $selectedCategory === '' ? 'selected' : '' }}>Pilih Kategori</option>
                        <option value="stiker" {{ $selectedCategory === 'stiker' ? 'selected' : '' }}>Stiker</option>
                        <option value="handmade craft" {{ $selectedCategory === 'handmade craft' ? 'selected' : '' }}>Handmade Craft</option>
                        <option value="keychain" {{ $selectedCategory === 'keychain' ? 'selected' : '' }}>Keychain</option>
                        <option value="gelang" {{ $selectedCategory === 'gelang' ? 'selected' : '' }}>Gelang</option>
                        <option value="kalung" {{ $selectedCategory === 'kalung' ? 'selected' : '' }}>Kalung</option>
                    </select>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Harga (Rp)</label>
                        <input type="number" name="price" id="productPrice" value="{{ $product->price ?? 0 }}" placeholder="50000" required min="1"
                            class="w-full border border-slate-300 bg-white px-4 py-3 rounded-3xl shadow-sm focus:border-blue-500 focus:ring-blue-200 focus:ring-2 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Stok</label>
                        <input type="number" name="stock" id="productStock" value="{{ $product->stock ?? 0 }}" placeholder="10" required min="0"
                            class="w-full border border-slate-300 bg-white px-4 py-3 rounded-3xl shadow-sm focus:border-blue-500 focus:ring-blue-200 focus:ring-2 outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Deskripsi</label>
                    <textarea name="description" id="productDescription" placeholder="Masukkan deskripsi produk..."
                        class="w-full border border-slate-300 bg-white px-4 py-3 rounded-3xl shadow-sm focus:border-blue-500 focus:ring-blue-200 focus:ring-2 outline-none h-24">{{ $product->description ?? '' }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Gambar Produk</label>
                    <input type="file" name="image" id="productImage" accept="image/*"
                        class="w-full border border-slate-300 bg-white px-4 py-3 rounded-3xl shadow-sm focus:border-blue-500 focus:ring-blue-200 focus:ring-2 outline-none">
                    <p class="text-xs text-slate-500 mt-1">Format: JPG, PNG, GIF (Max 2MB). Jika ingin pakai link, gunakan Image URL di bawah.</p>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Image URL</label>
                    <input type="text" name="image_url" id="productImageUrl" value="{{ request()->old('image_url', $product->image ?? '') }}" placeholder="Tempel copy image location di sini"
                        class="w-full border border-slate-300 bg-white px-4 py-3 rounded-3xl shadow-sm focus:border-blue-500 focus:ring-blue-200 focus:ring-2 outline-none">
                    <p class="text-xs text-slate-500 mt-1">Jika memakai URL, file upload tidak wajib.</p>
                </div>

                <div class="flex gap-3">
                    <button type="submit" class="flex-1 rounded-full bg-blue-600 px-4 py-3 text-sm font-semibold text-white shadow-sm hover:bg-blue-700 transition">
                        {{ isset($product->id) && $product->id ? '✓ Perbarui Produk' : '✓ Tambah Produk' }}
                    </button>
                    <a href="/admin/products" class="flex-1 rounded-full border border-slate-300 px-4 py-3 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-100 transition text-center">
                        Batal
                    </a>
                </div>
            </form>
        </div>

        <!-- PREVIEW SECTION -->
        <div class="rounded-3xl bg-white p-6 shadow-xl sticky top-6 h-fit">
            <p class="text-sm font-semibold text-slate-700 mb-4">Preview Produk:</p>
            
            <div class="product-preview bg-white rounded-[30px] shadow-lg overflow-hidden border-2 border-dashed border-slate-200">
                @php
                    $previewImageUrl = isset($product->image) && $product->image
                        ? (\Illuminate\Support\Str::startsWith($product->image, ['http://', 'https://']) ? $product->image : \Illuminate\Support\Facades\Storage::url($product->image))
                        : 'https://via.placeholder.com/300x240?text=Pilih+Gambar';
                @endphp
                <div class="relative overflow-hidden bg-slate-100 h-52 flex items-center justify-center">
                    <img id="previewImage" src="{{ $previewImageUrl }}" 
                        alt="Preview" class="w-full h-52 object-cover">
                    <span id="categoryBadge" class="absolute top-4 left-4 inline-flex rounded-full bg-white/90 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.25em] text-blue-600 shadow-sm">
                        @php
                            $productCategoryLabel = 'Kategori';
                            if (isset($product->category) && $product->category) {
                                $productCategoryLabel = ucfirst($product->category);
                            } elseif (isset($product->category_id)) {
                                $categoryMap = [
                                    1 => 'Stiker',
                                    2 => 'Handmade Craft',
                                    3 => 'Keychain',
                                    4 => 'Gelang',
                                    5 => 'Kalung',
                                ];
                                $productCategoryLabel = $categoryMap[$product->category_id] ?? 'Kategori';
                            }
                        @endphp
                        {{ $productCategoryLabel }}
                    </span>
                </div>
                <div class="p-4">
                    <h2 id="previewName" class="text-base font-semibold text-slate-900">{{ $product->name ?? 'Nama Produk' }}</h2>
                    <p id="previewPrice" class="mt-2 text-blue-600 font-bold text-lg">Rp {{ number_format($product->price ?? 0) }}</p>
                    <p id="previewStock" class="text-xs uppercase tracking-[0.2em] text-slate-400 mt-2">Stok: {{ $product->stock ?? 0 }}</p>
                    <p id="previewDescription" class="text-xs text-slate-600 mt-3">{{ $product->description ?? 'Deskripsi produk akan tampil di sini' }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Real-time preview update
    document.getElementById('productName').addEventListener('input', function() {
        document.getElementById('previewName').textContent = this.value || 'Nama Produk';
    });

    document.getElementById('productPrice').addEventListener('input', function() {
        const price = parseInt(this.value) || 0;
        document.getElementById('previewPrice').textContent = 'Rp ' + price.toLocaleString('id-ID');
    });

    document.getElementById('productStock').addEventListener('input', function() {
        document.getElementById('previewStock').textContent = 'Stok: ' + (this.value || 0);
    });

    document.getElementById('productCategory').addEventListener('change', function() {
        const categoryMap = {
            'stiker': 'Stiker',
            'handmade craft': 'Handmade Craft',
            'keychain': 'Keychain',
            'gelang': 'Gelang',
            'kalung': 'Kalung'
        };
        const categoryLabel = categoryMap[this.value] || 'Kategori';
        document.getElementById('categoryBadge').textContent = categoryLabel;
    });

    document.getElementById('productDescription').addEventListener('input', function() {
        document.getElementById('previewDescription').textContent = this.value || 'Deskripsi produk akan tampil di sini';
    });

    document.getElementById('productImage').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                document.getElementById('previewImage').src = event.target.result;
            };
            reader.readAsDataURL(file);
            document.getElementById('productImageUrl').value = '';
        }
    });

    document.getElementById('productImageUrl').addEventListener('input', function() {
        if (!document.getElementById('productImage').files.length) {
            const url = this.value.trim();
            if (url) {
                document.getElementById('previewImage').src = url;
            }
        }
    });
</script>

@endsection