@extends('layouts.app')

@section('content')

<div class="space-y-6">
    <div class="rounded-[36px] bg-white p-6 shadow-2xl overflow-hidden relative">
        <div class="absolute inset-x-6 top-0 h-48 rounded-[32px] bg-gradient-to-r from-blue-100 via-sky-100 to-white opacity-80 blur-2xl"></div>
        <div class="relative grid gap-6 md:grid-cols-[1.2fr_0.8fr] items-center">
            <div>
                <span class="inline-flex rounded-full bg-blue-100 text-blue-600 text-xs font-semibold px-3 py-1 uppercase tracking-[0.24em]">Featured</span>
                <h1 class="mt-4 text-4xl font-bold text-slate-900">
                    🏠 {{ request('search') ? 'Hasil pencarian untuk "' . request('search') . '"' : 'Selamat Datang di Beranda' }}
                </h1>
                <p class="mt-3 text-slate-600 max-w-xl">
                    Lihat koleksi aksesoris biru terbaru dengan desain yang lucu.
                    Pilih produk favoritmu dan tambahkan ke keranjang dengan mudah.
                </p>
            </div>

            <div class="relative rounded-[32px] overflow-hidden bg-sky-50 shadow-xl">
                @php
                    $heroImage = optional($heroProduct)->image;

                    if (! $heroImage) {
                        $heroImage = 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQyGoyuiQLGsKRouysWGfrdFusw6fZOXkK_NQ&s';
                    } elseif (! \Illuminate\Support\Str::startsWith($heroImage, ['http://', 'https://'])) {
                        $heroImage = \Illuminate\Support\Facades\Storage::url($heroImage);
                    }
                @endphp

                <img
                    src="{{ $heroImage }}"
                    alt="{{ optional($heroProduct)->name ?: 'Featured product' }}"
                    class="w-full h-80 object-cover"
                >

                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/30 via-transparent to-transparent"></div>

                <div class="absolute bottom-6 left-6 text-white">
                    <div class="text-sm uppercase tracking-[0.24em] text-slate-100/90">
                        Produk unggulan
                    </div>

                    <h2 class="text-3xl font-bold">
                        {{ optional($heroProduct)->name ?: 'Koleksi terbaru' }}
                    </h2>
                </div>
            </div>
        </div>
    </div>

    <div class="rounded-3xl bg-gradient-to-r from-sky-100 via-white to-blue-100 p-6 shadow-xl">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-slate-900">Produk</h2>

                <p class="text-sm text-slate-500 mt-1">
                    Kategori sesuai pernak-pernik:
                    Stiker, Handmade Craft, Keychain, Gelang, Kalung.
                </p>
            </div>

            <div class="flex flex-wrap gap-2">
                @php
                    $filterQuery = request()->except('category');
                @endphp

                <a
                    href="{{ $filterQuery ? url()->current() . '?' . http_build_query($filterQuery) : url()->current() }}"
                    class="rounded-full px-4 py-2 text-sm font-semibold
                    {{ empty(request('category'))
                        ? 'border border-blue-500 bg-blue-500 text-white shadow-sm'
                        : 'border border-slate-300 bg-white text-slate-700 hover:border-blue-500 hover:text-blue-600 transition' }}"
                >
                    Semua
                </a>

                @foreach([
                    'stiker' => 'Stiker',
                    'handmade craft' => 'Handmade Craft',
                    'keychain' => 'Keychain',
                    'gelang' => 'Gelang',
                    'kalung' => 'Kalung'
                ] as $slug => $label)

                    @php
                        $filters = $filterQuery;
                        $filters['category'] = $slug;
                    @endphp

                    <a
                        href="{{ url()->current() . '?' . http_build_query($filters) }}"
                        class="rounded-full px-4 py-2 text-sm font-semibold
                        {{ request('category') === $slug
                            ? 'border border-blue-500 bg-blue-500 text-white shadow-sm'
                            : 'border border-slate-300 bg-white text-slate-700 hover:border-blue-500 hover:text-blue-600 transition' }}"
                    >
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-3 mt-4">
        @if ($products->count() === 0)
            <div class="sm:col-span-2 xl:col-span-3 rounded-3xl bg-white p-8 shadow-xl text-center">
                <p class="text-lg font-semibold text-slate-900">Tidak ada produk ditemukan.</p>
                <p class="mt-2 text-sm text-slate-500">Coba kata kunci lain atau hapus filter pencarian.</p>
            </div>
        @endif

        @foreach ($products as $product)

            @php
                if (! empty($product->category)) {
                    $category = ucfirst($product->category);
                } else {
                    $lowerName = strtolower($product->name);

                    if (str_contains($lowerName, 'stiker')) {
                        $category = 'Stiker';
                    } elseif (str_contains($lowerName, 'handmade') || str_contains($lowerName, 'craft')) {
                        $category = 'Handmade Craft';
                    } elseif (str_contains($lowerName, 'keychain')) {
                        $category = 'Keychain';
                    } elseif (str_contains($lowerName, 'gelang')) {
                        $category = 'Gelang';
                    } elseif (str_contains($lowerName, 'kalung')) {
                        $category = 'Kalung';
                    } else {
                        $category = 'Pernak-pernik';
                    }
                }

                $stock = $product->stock ?? 10;

                $description = $product->description
                    ?? 'Pernak-pernik yang lucu dan nyaman untuk gaya sehari-hari.';

                $imageUrl = $product->image ?? 'https://via.placeholder.com/300x240';

                if (
                    $imageUrl &&
                    ! \Illuminate\Support\Str::startsWith($imageUrl, ['http://', 'https://'])
                ) {
                    $imageUrl = \Illuminate\Support\Facades\Storage::url($imageUrl);
                }

                $isFavorited = in_array($product->id, $favoriteIds);
            @endphp

            <div
                class="product-card bg-white rounded-[30px] shadow-lg overflow-hidden hover:-translate-y-1 transition transform cursor-pointer"
                data-id="{{ $product->id }}"
                data-name="{{ $product->name }}"
                data-price="{{ $product->price }}"
                data-category="{{ $category }}"
                data-stock="{{ $stock }}"
                data-image="{{ $imageUrl }}"
                data-description="{{ e($description) }}"
                data-favorited="{{ $isFavorited ? '1' : '0' }}"
            >
                <div class="relative overflow-hidden">

                    <img
                        src="{{ $imageUrl }}"
                        alt="{{ $product->name }}"
                        class="w-full h-52 object-cover"
                    >

                    <span class="absolute top-4 left-4 inline-flex rounded-full bg-white/90 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.25em] text-blue-600 shadow-sm">
                        {{ $category }}
                    </span>

                    <button
                        type="button"
                        class="favorite-toggle-btn absolute top-4 right-4 inline-flex h-10 w-10 items-center justify-center rounded-full bg-white/90 text-rose-500 hover:bg-rose-100 transition shadow"
                        data-favorited="{{ $isFavorited ? '1' : '0' }}"
                        aria-label="{{ $isFavorited ? 'Hapus favorit' : 'Tambahkan favorit' }}"
                    >
                        {!! $isFavorited ? '❤️' : '🤍' !!}
                    </button>
                </div>

                <div class="p-4">
                    <h2 class="text-base font-semibold text-slate-900">
                        {{ $product->name }}
                    </h2>

                    <p class="mt-2 text-blue-600 font-bold text-lg">
                        Rp {{ number_format($product->price) }}
                    </p>

                    <p class="text-xs uppercase tracking-[0.2em] text-slate-400 mt-2">
                        Stok: {{ $stock }}
                    </p>

                    <div class="mt-4 flex gap-3">
                        <button
                            type="button"
                            class="open-detail-btn flex-1 rounded-full border border-slate-300 px-4 py-3 text-sm font-semibold text-slate-700 hover:border-blue-500 hover:text-blue-600 transition"
                        >
                            Lihat
                        </button>
                        <button
                            type="button"
                            class="open-cart-btn flex-1 rounded-full bg-orange-500 text-white px-4 py-3 text-sm font-semibold hover:bg-orange-600 transition"
                        >
                            Keranjang
                        </button>
                    </div>
                </div>
            </div>

        @endforeach
    </div>
</div>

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

<div id="cart-toast" class="fixed bottom-4 left-1/2 z-50 hidden w-full max-w-xl -translate-x-1/2 px-4">
    <div class="rounded-[36px] bg-slate-900/95 p-4 shadow-2xl text-white backdrop-blur-sm flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p id="cart-toast-text" class="text-sm font-semibold">Produk berhasil ditambahkan ke keranjang.</p>
        </div>
        <div class="flex items-center gap-2">
            <button id="view-cart-btn" type="button" class="rounded-full bg-orange-500 px-4 py-2 text-sm font-semibold text-white hover:bg-orange-400 transition">Lihat Keranjang</button>
            <button id="close-cart-toast-btn" type="button" class="rounded-full border border-white/20 px-3 py-2 text-sm text-white hover:bg-white/10 transition">Tutup</button>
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
    const addToCartBtn = document.getElementById('add-to-cart-btn');
    const detailMessage = document.getElementById('detail-message');
    const headerCartCount = document.getElementById('header-cart-count');
    const cartToast = document.getElementById('cart-toast');
    const cartToastText = document.getElementById('cart-toast-text');
    const viewCartBtn = document.getElementById('view-cart-btn');
    const closeCartToastBtn = document.getElementById('close-cart-toast-btn');
    const csrfToken = document.head.querySelector('meta[name="csrf-token"]').content;
    const isAuthenticated = @json(auth()->check());

    let currentProduct = null;

    function showCartToast(count) {
        if (!cartToast || !cartToastText) return;
        cartToastText.textContent = count > 1
            ? `${count} barang sekarang ada di keranjang. Klik Lihat Keranjang untuk lanjut.`
            : `1 barang berhasil ditambahkan ke keranjang.`;
        cartToast.classList.remove('hidden');
        cartToast.classList.add('flex');
        window.clearTimeout(cartToast.hideTimeout);
        cartToast.hideTimeout = window.setTimeout(() => {
            cartToast.classList.add('hidden');
            cartToast.classList.remove('flex');
        }, 4500);
    }

    function showMessage(text, type = 'success') {
        if (!detailMessage) return;
        detailMessage.textContent = text;
        detailMessage.className = type === 'error' ? 'text-sm font-semibold text-rose-600' : 'text-sm font-semibold text-emerald-600';
    }

    function updateFavoriteButton(isFavorited) {
        if (!currentProduct) return;
        currentProduct.favorited = isFavorited;
    }

    function refreshCardFavoriteState(card, isFavorited) {
        const favoriteBtn = card.querySelector('.favorite-toggle-btn');
        if (!favoriteBtn) return;
        favoriteBtn.dataset.favorited = isFavorited ? '1' : '0';
        favoriteBtn.innerHTML = isFavorited ? '❤️' : '🤍';
        favoriteBtn.setAttribute('aria-label', isFavorited ? 'Hapus favorit' : 'Tambahkan favorit');
        card.dataset.favorited = isFavorited ? '1' : '0';
    }

    function updateHeaderCartCount(count) {
        if (!headerCartCount) return;
        headerCartCount.textContent = count;
    }

    function openModal(product) {
        currentProduct = product;
        detailName.textContent = product.name;
        detailCategory.textContent = product.category;
        detailImage.src = product.image;
        detailPrice.textContent = 'Rp ' + Number(product.price).toLocaleString('id-ID');
        detailDescription.textContent = product.description;
        detailStock.textContent = product.stock + ' tersisa';
        updateFavoriteButton(product.favorited === '1' || product.favorited === 1 || product.favorited === true);
        showMessage('');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeModal() {
        modal.classList.remove('flex');
        modal.classList.add('hidden');
    }

    function toggleFavorite(productId, card, button) {
        if (!isAuthenticated) {
            window.location.href = '/login';
            return;
        }

        const currentlyFavorited = button.dataset.favorited === '1';
        const method = currentlyFavorited ? 'remove' : 'add';

        fetch(`/favorites/${method}/${productId}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
            body: JSON.stringify({}),
        })
            .then(response => response.json())
            .then(data => {
                if (!data.success) {
                    if (data.message === 'Login required') {
                        window.location.href = '/login';
                        return;
                    }
                    showMessage(data.message || 'Tidak bisa mengubah favorit.', 'error');
                    return;
                }

                const newState = !currentlyFavorited;
                if (button) {
                    button.dataset.favorited = newState ? '1' : '0';
                    button.innerHTML = newState ? '❤️' : '🤍';
                }
                if (card) {
                    refreshCardFavoriteState(card, newState);
                }
                showMessage(newState ? 'Produk ditambahkan ke favorit.' : 'Produk dihapus dari favorit.');
            })
            .catch(() => {
                showMessage('Terjadi kesalahan, ulangi lagi.', 'error');
            });
    }

    function addToCart(productId) {
        fetch(`/cart/add/${productId}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
            body: JSON.stringify({}),
        })
            .then(response => response.json())
            .then(data => {
                if (!data.success) {
                    showMessage(data.message || 'Tidak bisa menambah ke keranjang.', 'error');
                    return;
                }

                if (headerCartCount) {
                    updateHeaderCartCount(data.cartCount);
                }
                showMessage('Produk berhasil ditambahkan ke keranjang.');
                showCartToast(data.cartCount);
            })
            .catch(() => {
                showMessage('Terjadi kesalahan saat menambahkan ke keranjang.', 'error');
            });
    }

    document.querySelectorAll('.favorite-toggle-btn').forEach(button => {
        button.addEventListener('click', function (event) {
            event.stopPropagation();
            const card = button.closest('.product-card');
            const productId = card.dataset.id;
            toggleFavorite(productId, card, button);
        });
    });

    document.querySelectorAll('.product-card').forEach(card => {
        card.addEventListener('click', function (event) {
            const withinButton = event.target.closest('button');

            if (
                withinButton &&
                !event.target.closest('.open-detail-btn') &&
                !event.target.closest('.open-cart-btn')
            ) return;

            const product = {
                id: card.dataset.id,
                name: card.dataset.name,
                price: card.dataset.price,
                category: card.dataset.category,
                stock: card.dataset.stock,
                image: card.dataset.image,
                description: card.dataset.description,
                favorited: card.dataset.favorited,
            };

            openModal(product);
        });
    });

    document.querySelectorAll('.open-detail-btn').forEach(btn => {
        btn.addEventListener('click', function (event) {
            event.stopPropagation();
            const card = event.target.closest('.product-card');
            if (card) card.click();
        });
    });

    document.querySelectorAll('.open-cart-btn').forEach(btn => {
        btn.addEventListener('click', function (event) {
            event.stopPropagation();
            const card = event.target.closest('.product-card');
            if (!card) return;
            addToCart(card.dataset.id);
        });
    });

    if (addToCartBtn) {
        addToCartBtn.addEventListener('click', function () {
            if (!currentProduct) return;
            addToCart(currentProduct.id);
        });
    }
if (viewCartBtn) {
        viewCartBtn.addEventListener('click', function () {
            window.location.href = '/cart';
        });
    }

    if (closeCartToastBtn) {
        closeCartToastBtn.addEventListener('click', function () {
            if (!cartToast) return;
            cartToast.classList.add('hidden');
            cartToast.classList.remove('flex');
            window.clearTimeout(cartToast.hideTimeout);
        });
    }

    
    detailClose.addEventListener('click', closeModal);
    modal.addEventListener('click', function (event) {
        if (event.target === modal) {
            closeModal();
        }
    });
});
</script>

@endsection