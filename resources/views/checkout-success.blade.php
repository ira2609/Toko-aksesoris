@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="rounded-3xl bg-white p-6 shadow-xl text-center">
        <div class="inline-flex items-center justify-center mx-auto h-20 w-20 rounded-full bg-blue-100 text-blue-600 text-4xl">✓</div>
        <h1 class="mt-6 text-3xl font-bold text-slate-900">Pesanan Berhasil!</h1>
        <p class="mt-2 text-slate-600">Terima kasih, pesanan kamu sudah diproses dengan metode pembayaran <span class="font-semibold text-blue-600">{{ $paymentMethod }}</span>.</p>
    </div>

    @if($paymentMethod === 'QRIS')
        <div class="rounded-3xl bg-white p-6 shadow-xl text-center">
            <h2 class="text-xl font-semibold text-slate-900 mb-4">Scan QRIS untuk Pembayaran</h2>
            <div class="inline-block p-4 bg-slate-50 rounded-3xl">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=QRIS+Payment" alt="QRIS Code" class="w-48 h-48 mx-auto">
            </div>
            <p class="mt-4 text-sm text-slate-500">Scan kode QR ini menggunakan aplikasi e-wallet Anda.</p>
        </div>
    @endif

    <div class="rounded-3xl bg-sky-50 p-6 shadow-lg">
        <h2 class="text-xl font-semibold text-slate-900">Ringkasan Pembayaran</h2>
        <div class="mt-4 grid gap-4 sm:grid-cols-2">
            <div class="rounded-3xl bg-white p-4 shadow-sm">
                <p class="text-sm text-slate-500">Metode</p>
                <p class="mt-2 text-lg font-semibold text-slate-900">{{ $paymentMethod }}</p>
            </div>
            <div class="rounded-3xl bg-white p-4 shadow-sm">
                <p class="text-sm text-slate-500">Total Dibayar</p>
                <p class="mt-2 text-lg font-semibold text-blue-600">Rp {{ number_format($totalPrice) }}</p>
            </div>
        </div>
    </div>

    <div class="rounded-3xl bg-white p-6 shadow-xl text-center">
        <a href="/" class="inline-flex items-center justify-center rounded-full bg-blue-600 px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-blue-700 transition">Kembali ke Beranda</a>
    </div>
</div>
@endsection