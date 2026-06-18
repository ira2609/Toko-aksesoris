@extends('layouts.app')

@section('content')

<div class="space-y-4">
    <div class="rounded-3xl bg-gradient-to-r from-sky-100 via-white to-blue-100 p-6 shadow-xl">
        <div class="hidden" id="cart-product-detail" data-details=""></div>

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
                    </div>
                </div>
            </div>
        </div>

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-2xl font-bold text-slate-900 mb-1">Keranjang</h2>
                <p class="text-sm text-slate-500">Cek barang favoritmu sebelum checkout.</p>
            </div>
            <a href="/" class="inline-flex items-center justify-center rounded-full bg-white/80 border border-white/50 px-5 py-2 text-sm font-semibold text-slate-700 shadow-sm hover:bg-white transition">
                ← Kembali
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="rounded-3xl bg-emerald-50 border border-emerald-200 p-4 text-sm text-emerald-700 mb-2 shadow-sm">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="rounded-3xl bg-rose-50 border border-rose-200 p-4 text-sm text-rose-700 mb-2 shadow-sm">
            {{ session('error') }}
        </div>
    @endif

    @guest
        <div class="rounded-3xl bg-amber-50 border border-amber-200 p-4 text-sm text-amber-700 mb-2 shadow-sm">
            Checkout hanya bisa dilakukan oleh pengguna yang sudah login. <a href="/login" class="font-semibold text-blue-600 hover:text-blue-800">Login sekarang</a> untuk melanjutkan.
        </div>
    @endguest

    @if($items->isEmpty())
        <div class="rounded-3xl bg-white p-6 shadow-lg text-center">
            <div class="inline-flex items-center justify-center w-16 h-16 mx-auto rounded-full bg-blue-100 text-2xl">🛍️</div>
            <h3 class="mt-4 text-lg font-semibold text-slate-700">Keranjang kosong</h3>
            <p class="text-sm text-slate-500 mt-2">Ayo pilih aksesoris biru lucu dan tambahkan ke keranjangmu.</p>
            <a href="/" class="mt-4 inline-block bg-blue-500 text-white px-5 py-2 rounded-full shadow hover:bg-blue-600 transition">Belanja Sekarang</a>
        </div>
    @else
        @php
            $totalItems = $items->sum('quantity');
            $totalPrice = $items->sum(fn($item) => $item['price'] * $item['quantity']);
        @endphp

        <form action="/checkout" method="POST" class="grid gap-6 xl:grid-cols-[1.7fr_1fr]" id="checkout-form">
            @csrf

            <div class="space-y-4">
                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center rounded-3xl bg-white p-5 shadow transition hover:-translate-y-1 gap-3">
                    <div>
                        <h3 class="text-lg font-semibold text-slate-800">Keranjang</h3>
                        <p class="text-sm text-slate-500">Centang item untuk checkout atau hapus.</p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <label class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-slate-50 px-4 py-2 text-sm text-slate-700 shadow-sm cursor-pointer">
                            <input id="select-all-checkbox" type="checkbox" class="h-4 w-4 text-blue-600 focus:ring-blue-500" checked>
                            Checkout semua
                        </label>

                        <button id="delete-selected-btn" type="button" disabled
                                class="disabled:opacity-50 disabled:cursor-not-allowed rounded-full bg-rose-600 text-white px-4 py-2 text-sm font-semibold hover:bg-rose-700 transition">
                            Hapus Item Terpilih
                        </button>
                    </div>
                </div>

                @foreach ($items as $item)
                    @php
                        $qty = (int)($item['quantity'] ?? 1);
                        $price = (int)($item['price'] ?? 0);
                        $lineTotal = $price * $qty;
                    @endphp

                    <div class="relative bg-white p-5 rounded-3xl shadow transition hover:-translate-y-1">
                        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                            <div class="flex items-start gap-4 flex-1">
                                <div>
                                    <label class="inline-flex items-start gap-3 cursor-pointer">
                                        <input type="checkbox"
                                               name="checkout_items[]"
                                               class="checkout-item-checkbox h-4 w-4 text-blue-600 focus:ring-blue-500 mt-1"
                                               value="{{ $item['id'] }}"
                                               checked
                                               data-unit-price="{{ $price }}"
                                               data-quantity="{{ $qty }}" />

                                        <div class="flex items-start gap-4">
                                            <div class="w-20 h-20 rounded-2xl bg-slate-100 overflow-hidden border border-slate-200">
                                                @php
                                                    $img = $item['image'] ?? null;
                                                    if (! $img) {
                                                        $img = 'https://via.placeholder.com/300x240?text=Aksesoris';
                                                    }
                                                @endphp
                                                <img src="{{ $img }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover" onerror="this.onerror=null;this.src='https://via.placeholder.com/300x240?text=Aksesoris';" />
                                            </div>

                                            <div>
                                                <h3 class="text-lg font-semibold text-slate-800">{{ $item['name'] }}</h3>
                                                <p class="text-sm text-slate-500">Rp {{ number_format($price) }} / pcs</p>
                                                <p class="text-xs uppercase tracking-[0.2em] text-slate-400 mt-2">
                                                    {{ $item['category'] ?? 'Pernak-pernik' }}
                                                </p>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                            </div>

                            <div class="flex items-center gap-3">
                                <div class="rounded-3xl bg-blue-50 px-4 py-2 text-sm text-blue-700 flex items-center gap-3">
                                    <button type="button" data-decrement-id="{{ $item['id'] }}" class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-white border border-sky-200 text-sky-700 hover:bg-sky-100 transition" aria-label="Kurangi {{ $item['name'] }}">−</button>
                                    <span class="font-semibold">{{ $item['quantity'] }}</span>
                                    <button type="button" data-increment-id="{{ $item['id'] }}" class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-white border border-sky-200 text-sky-700 hover:bg-sky-100 transition" aria-label="Tambah {{ $item['name'] }}">+</button>
                                </div>
                                <div class="text-lg font-bold text-blue-600">
                                    Rp {{ number_format($lineTotal) }}
                                </div>
                                <button type="button" data-remove-id="{{ $item['id'] }}" class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-slate-100 text-slate-600 hover:bg-rose-100 hover:text-rose-700 transition" aria-label="Hapus {{ $item['name'] }} dari keranjang">✕</button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="rounded-3xl bg-white p-6 shadow-xl">
                <h3 class="text-xl font-semibold text-slate-900">Ringkasan Pembayaran</h3>
                <p class="text-sm text-slate-500 mt-1">Item terpilih dihitung otomatis.</p>

                <div class="mt-6 rounded-3xl bg-sky-50 p-5">
                    <div class="mb-4">
                        <p class="text-sm text-slate-500">Item terpilih</p>
                        <p id="selected-count" class="text-2xl font-bold text-slate-900">{{ $totalItems }} barang</p>
                    </div>
                    <div>
                        <p class="text-sm text-slate-500">Total harga terpilih</p>
                        <p id="selected-total" class="text-3xl font-bold text-blue-600">Rp {{ number_format($totalPrice) }}</p>
                    </div>
                </div>

                <div class="mt-6 space-y-4">
                    <div class="space-y-3">
                        <p class="text-sm font-semibold text-slate-700">Metode Pembayaran</p>
                        <label class="flex items-center gap-3 rounded-3xl border border-slate-200 bg-white p-4 shadow-sm hover:border-blue-300 transition">
                            <input type="radio" name="payment_method" value="dana" class="h-4 w-4 text-blue-600 focus:ring-blue-500" checked>
                            <span class="flex-1 text-sm font-medium text-slate-800">Dana</span>
                        </label>
                        <label class="flex items-center gap-3 rounded-3xl border border-slate-200 bg-white p-4 shadow-sm hover:border-blue-300 transition">
                            <input type="radio" name="payment_method" value="paypal" class="h-4 w-4 text-blue-600 focus:ring-blue-500">
                            <span class="flex-1 text-sm font-medium text-slate-800">PayPal</span>
                        </label>
                        <label class="flex items-center gap-3 rounded-3xl border border-slate-200 bg-white p-4 shadow-sm hover:border-blue-300 transition">
                            <input type="radio" name="payment_method" value="qris" class="h-4 w-4 text-blue-600 focus:ring-blue-500">
                            <span class="flex-1 text-sm font-medium text-slate-800">QRIS</span>
                        </label>
                    </div>

                    <button type="submit" class="w-full rounded-full bg-blue-600 px-4 py-3 text-sm font-semibold text-white shadow-sm hover:bg-blue-700 transition">Bayar Sekarang</button>
                </div>
            </div>
        </form>
    @endif
</div>

@guest
    <div id="login-prompt-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/70 p-4">
        <div class="w-full max-w-md rounded-[36px] bg-white p-6 shadow-2xl">
            <h3 class="text-xl font-semibold text-slate-900">Silakan login terlebih dahulu</h3>
            <p class="mt-2 text-sm text-slate-600">Checkout hanya bisa dilakukan jika Anda sudah masuk sebagai pengguna.</p>
            <div class="mt-6 flex gap-3">
                <button id="login-prompt-login" class="flex-1 rounded-full bg-blue-600 px-4 py-3 text-sm font-semibold text-white hover:bg-blue-700 transition">Login Sekarang</button>
                <button id="login-prompt-close" class="flex-1 rounded-full border border-slate-300 px-4 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-100 transition">Tutup</button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const checkoutForm = document.querySelector('form[action="/checkout"]');
            const modal = document.getElementById('login-prompt-modal');
            if (!checkoutForm || !modal) return;

            checkoutForm.addEventListener('submit', function (event) {
                event.preventDefault();
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            });
        });
    </script>
@endguest

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const csrfTokenMeta = document.querySelector('meta[name="csrf-token"]');
        const csrfToken = csrfTokenMeta ? csrfTokenMeta.getAttribute('content') : null;

        const selectAllCheckbox = document.getElementById('select-all-checkbox');
        const deleteSelectedBtn = document.getElementById('delete-selected-btn');

        const itemCheckboxes = Array.from(document.querySelectorAll('input.checkout-item-checkbox'));

        const selectedCountLabel = document.getElementById('selected-count');
        const selectedTotalLabel = document.getElementById('selected-total');

        function formatCurrency(value) {
            return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(value);
        }

        function getSelectedSummary() {
            let count = 0;
            let total = 0;

            itemCheckboxes.forEach(cb => {
                if (!cb.checked) return;

                const unitPrice = parseInt(cb.dataset.unitPrice || '0', 10) || 0;
                const quantity = parseInt(cb.dataset.quantity || '0', 10) || 0;

                count += quantity;
                total += unitPrice * quantity;
            });

            return { count, total };
        }

        function updateSummaryUI() {
            const { count, total } = getSelectedSummary();
            if (selectedCountLabel) selectedCountLabel.textContent = `${count} barang`;
            if (selectedTotalLabel) selectedTotalLabel.textContent = formatCurrency(total);

            if (deleteSelectedBtn) {
                deleteSelectedBtn.disabled = count === 0;
            }
        }

        function getSelectedIds() {
            return itemCheckboxes.filter(cb => cb.checked).map(cb => parseInt(cb.value, 10)).filter(Boolean);
        }

        if (selectAllCheckbox) {
            selectAllCheckbox.addEventListener('change', function () {
                itemCheckboxes.forEach(cb => cb.checked = this.checked);
                updateSummaryUI();
            });
        }

        itemCheckboxes.forEach(cb => {
            cb.addEventListener('change', function () {
                if (!selectAllCheckbox) return;

                const allChecked = itemCheckboxes.length > 0 && itemCheckboxes.every(box => box.checked);
                selectAllCheckbox.checked = allChecked;

                updateSummaryUI();
            });
        });

        if (deleteSelectedBtn) {
            deleteSelectedBtn.addEventListener('click', function () {
                const ids = getSelectedIds();
                if (ids.length === 0 || !csrfToken) return;

                fetch('/cart/remove-selected', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ ids }),
                })
                    .then(r => {
                        if (!r.ok) throw new Error('Request failed');
                        return r.json();
                    })
                    .then(() => window.location.reload())
                    .catch(() => window.location.reload());
            });
        }

        // initial
        updateSummaryUI();

        // increment/decrement/remove
        const removeButtons = Array.from(document.querySelectorAll('[data-remove-id]'));
        const decrementButtons = Array.from(document.querySelectorAll('[data-decrement-id]'));
        const incrementButtons = Array.from(document.querySelectorAll('[data-increment-id]'));

        removeButtons.forEach(button => {
            button.addEventListener('click', function () {
                const productId = this.getAttribute('data-remove-id');
                if (!productId || !csrfToken) return;

                fetch(`/cart/remove/${productId}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({}),
                }).then(r => {
                    if (r.ok) window.location.reload();
                });
            });
        });

        incrementButtons.forEach(button => {
            button.addEventListener('click', function () {
                const productId = this.getAttribute('data-increment-id');
                if (!productId || !csrfToken) return;

                fetch(`/cart/increment/${productId}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({}),
                }).then(r => {
                    if (r.ok) window.location.reload();
                });
            });
        });

        decrementButtons.forEach(button => {
            button.addEventListener('click', function () {
                const productId = this.getAttribute('data-decrement-id');
                if (!productId || !csrfToken) return;

                fetch(`/cart/decrement/${productId}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({}),
                }).then(r => {
                    if (r.ok) window.location.reload();
                });
            });
        });
    });
</script>

@endsection

