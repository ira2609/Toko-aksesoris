@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="rounded-3xl bg-white p-6 shadow-xl">
        <h1 class="text-3xl font-bold text-slate-900">Profil Saya</h1>
        <p class="mt-2 text-sm text-slate-500">Lihat riwayat pesanan dan status checkout Anda di sini.</p>
    </div>

    <div class="rounded-3xl bg-gradient-to-r from-sky-100 via-white to-blue-100 p-6 shadow-xl">
        <h2 class="text-2xl font-semibold text-slate-900">Riwayat Pesanan</h2>
        <p class="mt-1 text-sm text-slate-500">Semua pesanan yang diproses saat Anda sudah login.</p>
    </div>

    @if($orders->isEmpty())
        <div class="rounded-3xl bg-white p-6 shadow-lg text-center">
            <div class="inline-flex items-center justify-center h-16 w-16 mx-auto rounded-full bg-blue-100 text-blue-600 text-2xl">🕒</div>
            <h3 class="mt-4 text-lg font-semibold text-slate-800">Belum ada riwayat pesanan</h3>
            <p class="mt-2 text-sm text-slate-500">Tambahkan produk ke keranjang dan lakukan checkout untuk menyimpan riwayat di profil Anda.</p>
            <a href="/" class="mt-5 inline-flex items-center justify-center rounded-full bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-sm hover:bg-blue-700 transition">Kembali ke Beranda</a>
        </div>
    @else
        <div class="space-y-4">
            @foreach($orders as $order)
                <div class="rounded-3xl bg-white p-6 shadow-lg">
                    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
                        <div>
                            <p class="text-sm text-slate-500">Order ID</p>
                            <p class="text-lg font-semibold text-slate-900">#{{ $order['id'] }}</p>
                        </div>
                        <div class="text-sm text-slate-500">
                            {{ $order['date'] }}
                        </div>
                    </div>

                    <div class="mt-4 grid gap-4 sm:grid-cols-3">
                        <div class="rounded-3xl bg-sky-50 p-4">
                            <p class="text-xs uppercase tracking-[0.24em] text-slate-500">Metode Pembayaran</p>
                            <p class="mt-2 font-semibold text-slate-900">{{ $order['payment_method'] }}</p>
                        </div>
                        <div class="rounded-3xl bg-sky-50 p-4">
                            <p class="text-xs uppercase tracking-[0.24em] text-slate-500">Total Harga</p>
                            <p class="mt-2 font-semibold text-blue-600">Rp {{ number_format($order['total_price']) }}</p>
                        </div>
                        <div class="rounded-3xl bg-sky-50 p-4">
                            <p class="text-xs uppercase tracking-[0.24em] text-slate-500">Item</p>
                            <p class="mt-2 font-semibold text-slate-900">{{ count($order['items']) }} barang</p>
                        </div>
                    </div>

                    <div class="mt-5 border-t pt-4 space-y-3">
                        @foreach($order['items'] as $item)
                            <div class="flex justify-between gap-4 text-sm text-slate-700">
                                <span>{{ $item['name'] }} x{{ $item['quantity'] }}</span>
                                <span>Rp {{ number_format($item['price'] * $item['quantity']) }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection