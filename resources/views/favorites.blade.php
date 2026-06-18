@extends('layouts.app')

@section('content')

<div class="space-y-6">
<div class="rounded-3xl bg-gradient-to-r from-sky-100 via-white to-blue-100 p-6 shadow-xl">
        
        <div class="flex items-center justify-between gap-3 mb-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Favorit</h1>
                <p class="text-sm text-slate-500">Pilih barang favoritmu, lalu masukkan ke keranjang atau hapus.</p>
            </div>
            <a href="/" class="inline-flex items-center justify-center rounded-full bg-blue-600 px-5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-700 transition">← Kembali</a>
        </div>

        {{-- Toolbar Mass Action --}}
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-3">
                <label class="inline-flex items-center gap-2 cursor-pointer text-sm font-semibold text-slate-700">
                    <input id="select-all-fav" type="checkbox" class="fav-select-checkbox h-4 w-4 rounded border-slate-300" />
                    <span>Pilih Semua</span>
                </label>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <button id="delete-selected-fav-btn" type="button" disabled
                        class="disabled:opacity-50 disabled:cursor-not-allowed rounded-full bg-rose-500 text-white px-4 py-2 text-sm font-semibold hover:bg-rose-600 transition">
                    Delete Item Terpilih
                </button>

                <button id="add-selected-to-cart-btn" type="button" disabled
                        class="disabled:opacity-50 disabled:cursor-not-allowed rounded-full bg-orange-500 text-white px-4 py-2 text-sm font-semibold hover:bg-orange-600 transition">
                    Masukkan ke Keranjang
                </button>


            </div>
        </div>

        {{-- Favorites List --}}
        <div class="mt-6 grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
            @forelse ($products as $product)
                @php
                    $stock = $product->stock ?? 10;
                    $description = $product->description ?? '';
                    $imageUrl = $product->image ?? 'https://via.placeholder.com/300x240';
                @endphp

                <div class="product-card bg-white rounded-[30px] shadow-lg overflow-hidden hover:-translate-y-1 transition transform cursor-pointer relative"
                     data-id="{{ $product->id }}"
                     data-name="{{ $product->name }}"
                     data-price="{{ $product->price }}"
                     data-category="{{ $product->category }}"
                     data-stock="{{ $stock }}"
                     data-image="{{ $imageUrl }}"
                     data-description="{{ e($description) }}">

                    <label class="absolute top-4 left-4 z-10 inline-flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" class="fav-select-checkbox h-4 w-4 rounded border-slate-300" />
                    </label>

                    <div class="relative overflow-hidden">
                        <img src="{{ $imageUrl }}" alt="{{ $product->name }}" class="w-full h-52 object-cover" />

                        <button type="button"
                                class="favorite-toggle-btn absolute top-4 right-4 inline-flex h-10 w-10 items-center justify-center rounded-full bg-white/90 text-rose-500 hover:bg-rose-100 transition shadow"
                                aria-label="Hapus favorit">
                            ❤️
                        </button>

                    </div>

                    <div class="p-4">
                        <h2 class="text-base font-semibold text-slate-900">{{ $product->name }}</h2>
                        <p class="mt-2 text-blue-600 font-bold text-lg">Rp {{ number_format($product->price) }}</p>
                        <p class="text-xs uppercase tracking-[0.2em] text-slate-400 mt-2">Stok: {{ $stock }}</p>

                        <div class="mt-4 flex gap-3">
                            <button type="button" class="open-detail-btn flex-1 rounded-full border border-slate-300 px-4 py-3 text-sm font-semibold text-slate-700 hover:border-blue-500 hover:text-blue-600 transition">
                                Lihat
                            </button>
                            <button type="button" class="open-cart-btn flex-1 rounded-full bg-orange-500 text-white px-4 py-3 text-sm font-semibold hover:bg-orange-600 transition">
                                Keranjang
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="sm:col-span-2 xl:col-span-3 rounded-3xl bg-white p-8 shadow-xl text-center">
                    <p class="text-lg font-semibold text-slate-900">Belum ada favorit</p>
                    <p class="mt-2 text-sm text-slate-500">Tambahkan favorit dulu dari halaman beranda.</p>
                </div>
            @endforelse
        </div>

    </div>

    {{-- Product Detail Modal (copy from home) --}}
    <div id="product-detail-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/70 p-4">
        <div class="max-w-2xl w-full rounded-[36px] bg-white shadow-2xl overflow-hidden">
            <div class="flex items-center justify-between gap-3 border-b border-slate-200 px-5 py-4">
                <div>
                    <h2 id="detail-name" class="text-xl font-semibold text-slate-900"></h2>
                    <p id="detail-category" class="text-sm text-slate-500 mt-1"></p>
                </div>
                <button id="detail-close" type="button" class="text-slate-500 hover:text-slate-900">✕</button>
            </div>
            <div class="grid gap-4 lg:grid-cols-[1.1fr_0.9fr] p-5">
                <img id="detail-image" src="" alt="Detail produk" class="w-full h-72 object-cover rounded-[28px]">
                <div class="space-y-4">
                    <div>
                        <p class="text-sm text-slate-500">Harga</p>
                        <p id="detail-price" class="text-3xl font-bold text-blue-600"></p>
                    </div>
                    <div class="rounded-3xl bg-slate-50 p-4">
                        <p class="text-sm text-slate-500">Deskripsi Produk</p>
                        <p id="detail-description" class="mt-3 text-sm text-slate-700"></p>
                    </div>
                    <div class="rounded-3xl bg-slate-50 p-4">
                        <p class="text-sm text-slate-500">Stok</p>
                        <p id="detail-stock" class="mt-2 text-base font-semibold text-slate-900"></p>
                    </div>
                    <div class="grid gap-3">
                        <button id="add-to-cart-btn" type="button" class="w-full rounded-full bg-orange-500 text-white px-4 py-3 text-sm font-semibold hover:bg-orange-600 transition">Tambah ke Keranjang</button>
                        <p class="text-sm text-slate-500">Checkout hanya bisa dilakukan setelah login. Metode Dana, PayPal, dan QRIS tersedia di halaman keranjang.</p>
                        <div id="detail-message" class="text-sm font-medium"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('product-detail-modal');
    const detailName = document.getElementById('detail-name');
    const detailCategory = document.getElementById('detail-category');
    const detailImage = document.getElementById('detail-image');
    const detailPrice = document.getElementById('detail-price');
    const detailDescription = document.getElementById('detail-description');
    const detailStock = document.getElementById('detail-stock');
    const detailClose = document.getElementById('detail-close');

    let currentProduct = null;

    function openModal(product) {
        currentProduct = product;
        detailName.textContent = product.name;
        detailCategory.textContent = product.category;
        detailImage.src = product.image;
        detailPrice.textContent = 'Rp ' + Number(product.price).toLocaleString('id-ID');
        detailDescription.textContent = product.description;
        detailStock.textContent = product.stock + ' tersisa';
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeModal() {
        modal.classList.remove('flex');
        modal.classList.add('hidden');
    }

    document.querySelectorAll('.open-detail-btn').forEach(btn => {
        btn.addEventListener('click', function (event) {
            event.stopPropagation();
            const card = event.target.closest('.product-card');
            const product = {
                id: card.dataset.id,
                name: card.dataset.name,
                price: card.dataset.price,
                category: card.dataset.category,
                stock: card.dataset.stock,
                image: card.dataset.image,
                description: card.dataset.description,
            };
            openModal(product);
        });
    });

    detailClose.addEventListener('click', closeModal);
    modal.addEventListener('click', function (event) {
        if (event.target === modal) closeModal();
    });

    // CSRF
    const csrfTokenMeta = document.querySelector('meta[name="csrf-token"]');
    const csrfToken = csrfTokenMeta ? csrfTokenMeta.getAttribute('content') : null;

    // Mass actions
    const selectAll = document.getElementById('select-all-fav');
    const deleteSelectedFavBtn = document.getElementById('delete-selected-fav-btn');
    const addSelectedToCartBtn = document.getElementById('add-selected-to-cart-btn');
    const viewSelectedToCartBtn = document.getElementById('view-selected-to-cart-btn');

    // Only checkboxes for items, not the select-all checkbox
    const getItemCheckboxes = () => Array.from(document.querySelectorAll('.product-card .fav-select-checkbox'));

    function getSelectedFavoriteIds() {
        return getItemCheckboxes()
            .filter(cb => cb.checked)
            .map(cb => cb.closest('.product-card')?.dataset.id)
            .filter(Boolean);
    }

    function syncButtonsState() {
        const anyChecked = getSelectedFavoriteIds().length > 0;
        if (deleteSelectedFavBtn) deleteSelectedFavBtn.disabled = !anyChecked;
        if (addSelectedToCartBtn) addSelectedToCartBtn.disabled = !anyChecked;


        if (viewSelectedToCartBtn) {
            if (anyChecked) {
                viewSelectedToCartBtn.classList.remove('pointer-events-none', 'disabled:opacity-50', 'disabled:cursor-not-allowed');
                viewSelectedToCartBtn.classList.remove('disabled:opacity-50', 'disabled:cursor-not-allowed');
            } else {
                viewSelectedToCartBtn.classList.add('pointer-events-none');
            }
        }
    }

    // Select all
    if (selectAll) {
        selectAll.addEventListener('change', function () {
            const boxes = getItemCheckboxes();
            boxes.forEach(cb => cb.checked = this.checked);
            syncButtonsState();
        });
    }

    // Per-item checkbox
    getItemCheckboxes().forEach(cb => {
        cb.addEventListener('change', function () {
            const boxes = getItemCheckboxes();
            if (selectAll) selectAll.checked = boxes.length > 0 && boxes.every(b => b.checked);
            syncButtonsState();
        });
    });

    syncButtonsState();

    // Delete selected favorites
    if (deleteSelectedFavBtn) {
        deleteSelectedFavBtn.addEventListener('click', function () {
            const selectedIds = getSelectedFavoriteIds();
            if (selectedIds.length === 0) return;

            deleteSelectedFavBtn.disabled = true;

            let done = 0;
            let failed = 0;

            selectedIds.forEach(id => {
                fetch(`/favorites/remove/${id}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({}),
                })
                .then(r => {
                    if (r.ok) done++; else failed++;
                    if (done + failed === selectedIds.length) window.location.reload();
                })
                .catch(() => {
                    failed++;
                    if (done + failed === selectedIds.length) window.location.reload();
                });
            });
        });
    }

    // Add selected to cart
    if (addSelectedToCartBtn) {
        addSelectedToCartBtn.addEventListener('click', function () {
            const selectedIds = getSelectedFavoriteIds();
            if (selectedIds.length === 0) return;

            addSelectedToCartBtn.disabled = true;

            let done = 0;
            let failed = 0;

            selectedIds.forEach(id => {
                fetch(`/cart/add/${id}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({}),
                })
                    .then(r => r.json())
                    .then(data => {
                        if (data && data.success) done++; else failed++;
                        if (done + failed === selectedIds.length) window.location.href = '/cart';
                    })
                    .catch(() => {
                        failed++;
                        if (done + failed === selectedIds.length) window.location.href = '/cart';
                    });
            });
        });
    }

    // Per-item favorite toggle (unfavorite)
    document.querySelectorAll('.favorite-toggle-btn').forEach(button => {
        button.addEventListener('click', function (event) {
            event.stopPropagation();
            const card = button.closest('.product-card');
            const productId = card.dataset.id;

            fetch(`/favorites/remove/${productId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({}),
            }).then(() => window.location.reload());
        });
    });

    // Per-item add to cart
    document.querySelectorAll('.open-cart-btn').forEach(button => {
        button.addEventListener('click', function (event) {
            event.stopPropagation();
            const card = button.closest('.product-card');
            const productId = card.dataset.id;

            fetch(`/cart/add/${productId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({}),
            })
                .then(r => r.json())
                .then(data => {
                    if (data && data.success) {
                        button.textContent = '✔ Masuk Keranjang';
                        button.classList.remove('bg-orange-500');
                        button.classList.add('bg-emerald-500');
                        setTimeout(() => {
                            button.textContent = 'Keranjang';
                            button.classList.remove('bg-emerald-500');
                            button.classList.add('bg-orange-500');
                        }, 1200);
                    } else {
                        alert((data && data.message) || 'Gagal menambah ke keranjang.');
                    }
                })
                .catch(() => {
                    alert('Gagal menambah ke keranjang.');
                });
        });
    });

    // Modal add-to-cart
    const addToCartBtn = document.getElementById('add-to-cart-btn');
    if (addToCartBtn) {
        addToCartBtn.addEventListener('click', function () {
            if (!currentProduct) return;

            fetch(`/cart/add/${currentProduct.id}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({}),
            })
                .then(r => r.json())
                .then(data => {
                    // Always go to cart so user sees it
                    window.location.href = '/cart';
                })
                .catch(() => {
                    alert('Gagal menambah ke keranjang.');
                });
        });
    }
});
</script>

@endsection

