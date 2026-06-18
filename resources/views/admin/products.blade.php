@extends('layouts.app')

@section('content')

<div class="space-y-6">
    <div class="rounded-3xl bg-white p-6 shadow-xl">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold text-slate-900">Kelola Produk</h1>
                <p class="mt-2 text-sm text-slate-500">Tambah, edit, atau hapus produk dari katalog Anda.</p>
            </div>
            <a href="/admin/products/create" class="inline-flex items-center justify-center rounded-full bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-sm hover:bg-blue-700 transition">
                + Tambah Produk
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="rounded-3xl bg-emerald-50 border border-emerald-200 p-4 text-sm text-emerald-700 shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="rounded-3xl bg-white shadow-xl overflow-hidden">
        <div class="p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <form id="deleteSelectedForm" action="/admin/products/delete-selected" method="POST" class="hidden">
                @csrf
            </form>

            <div class="text-sm text-slate-600">
                Pilih beberapa produk lalu klik <span class="font-semibold text-slate-900">Hapus Terpilih</span>.
            </div>
            <button
                id="deleteSelectedBtn"
                type="button"
                class="inline-flex items-center justify-center rounded-full bg-red-600 px-5 py-3 text-sm font-semibold text-white shadow-sm hover:bg-red-700 transition">
                🗑️ Hapus Terpilih
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50">
                        <th class="px-6 py-4 text-left text-sm font-semibold text-slate-900 w-10">
                            <input type="checkbox" id="selectAllProducts" class="h-4 w-4 rounded border-slate-300">
                        </th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-slate-900">Nama Produk</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-slate-900">Kategori</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-slate-900">Harga</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-slate-900">Stok</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-slate-900">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($products as $product)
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
                        @endphp
                        <tr class="border-b border-slate-200 hover:bg-slate-50 transition">
                            <td class="px-6 py-4">
                                <input type="checkbox" name="ids[]" value="{{ $product->id }}" class="product-checkbox h-4 w-4 rounded border-slate-300" form="deleteSelectedForm">
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-900 font-medium">{{ $product->name }}</td>
                            <td class="px-6 py-4 text-sm text-slate-600">
                                <span class="inline-flex rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-700">{{ $category }}</span>
                            </td>
                            <td class="px-6 py-4 text-sm font-semibold text-blue-600">Rp {{ number_format($product->price) }}</td>
                            <td class="px-6 py-4 text-sm text-slate-600">{{ $product->stock ?? 0 }}</td>
                            <td class="px-6 py-4 text-sm space-x-2">
                                <a href="/admin/products/{{ $product->id }}/edit" class="inline-flex items-center gap-2 rounded-full bg-yellow-100 px-4 py-2 text-xs font-semibold text-yellow-700 hover:bg-yellow-200 transition">
                                    ✏️ Edit
                                </a>
                                <form action="/admin/products/{{ $product->id }}" method="POST" class="inline delete-product-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center gap-2 rounded-full bg-red-100 px-4 py-2 text-xs font-semibold text-red-700 hover:bg-red-200 transition">
                                        🗑️ Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-slate-500">
                                Belum ada produk. <a href="/admin/products/create" class="font-semibold text-blue-600 hover:text-blue-800">Tambah produk sekarang</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div id="deleteModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/70 p-4">
    <div class="max-w-md w-full rounded-[36px] bg-white shadow-2xl overflow-hidden">
        <div class="p-6">
            <h3 class="text-xl font-semibold text-slate-900">Hapus Produk</h3>
            <p class="mt-3 text-sm text-slate-500">Apakah kamu yakin ingin menghapus produk ini? Tindakan ini tidak bisa dibatalkan.</p>
            <div class="mt-6 flex gap-3">
                <button id="confirmDeleteBtn" type="button" class="flex-1 rounded-full bg-red-600 px-4 py-3 text-sm font-semibold text-white shadow-sm hover:bg-red-700 transition">Ya, hapus</button>
                <button id="cancelDeleteBtn" type="button" class="flex-1 rounded-full border border-slate-300 px-4 py-3 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-100 transition">Batal</button>
            </div>
            <p class="mt-4 text-xs text-slate-500">Hapus terpilih akan menghapus semua produk yang dicentang.</p>
        </div>
    </div>
</div>

<script>
    (function () {
        const deleteModal = document.getElementById('deleteModal');
        const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
        const cancelDeleteBtn = document.getElementById('cancelDeleteBtn');
        let pendingDeleteForm = null;

        function closeDeleteModal() {
            pendingDeleteForm = null;
            if (!deleteModal) return;
            deleteModal.classList.add('hidden');
            deleteModal.classList.remove('flex');
        }

        document.querySelectorAll('.delete-product-form').forEach(form => {
            form.addEventListener('submit', function (event) {
                event.preventDefault();
                event.stopPropagation();
                pendingDeleteForm = this;
                deleteModal.classList.remove('hidden');
                deleteModal.classList.add('flex');
            });
        });

        const selectAllProducts = document.getElementById('selectAllProducts');
        const productCheckboxes = document.querySelectorAll('.product-checkbox');

        if (selectAllProducts) {
            selectAllProducts.addEventListener('change', function () {
                productCheckboxes.forEach(cb => {
                    cb.checked = this.checked;
                });
            });
        }

        const deleteSelectedBtn = document.getElementById('deleteSelectedBtn');
        const deleteSelectedForm = document.getElementById('deleteSelectedForm');

        if (deleteSelectedBtn && deleteSelectedForm) {
            deleteSelectedBtn.addEventListener('click', function () {
                const selectedIds = Array.from(productCheckboxes)
                    .filter(cb => cb.checked)
                    .map(cb => cb.value);

                if (selectedIds.length === 0) {
                    alert('Pilih minimal 1 produk untuk dihapus.');
                    return;
                }

                // Build dynamic inputs into deleteSelectedForm
                deleteSelectedForm.querySelectorAll('input[name="ids[]"]').forEach(i => i.remove());
                selectedIds.forEach(id => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'ids[]';
                    input.value = id;
                    deleteSelectedForm.appendChild(input);
                });

                pendingDeleteForm = deleteSelectedForm;
                deleteModal.classList.remove('hidden');
                deleteModal.classList.add('flex');
            });
        }

        // If individual checkboxes change, reflect select-all state
        if (productCheckboxes && productCheckboxes.length > 0 && selectAllProducts) {
            productCheckboxes.forEach(cb => {
                cb.addEventListener('change', function () {
                    const allChecked = Array.from(productCheckboxes).every(x => x.checked);
                    const anyChecked = Array.from(productCheckboxes).some(x => x.checked);
                    selectAllProducts.checked = allChecked;
                    selectAllProducts.indeterminate = !allChecked && anyChecked;
                });
            });
        }

        if (confirmDeleteBtn) {
            confirmDeleteBtn.addEventListener('click', function () {
                if (pendingDeleteForm) {
                    pendingDeleteForm.submit();
                }
            });
        }

        if (cancelDeleteBtn) {
            cancelDeleteBtn.addEventListener('click', closeDeleteModal);
        }

        if (deleteModal) {
            deleteModal.addEventListener('click', function (event) {
                if (event.target === deleteModal) {
                    closeDeleteModal();
                }
            });
        }
    })();
</script>

@endsection