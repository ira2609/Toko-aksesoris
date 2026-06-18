@extends('layouts.app')

@section('content')

<div class="space-y-6">
    <div class="rounded-3xl bg-white p-6 shadow-xl">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold text-slate-900">Riwayat Pesanan</h1>
                <p class="mt-2 text-sm text-slate-500">Lihat semua pesanan yang masuk dari pelanggan.</p>
            </div>
            <a href="/admin/dashboard" class="inline-flex items-center justify-center rounded-full bg-slate-600 px-5 py-3 text-sm font-semibold text-white shadow-sm hover:bg-slate-700 transition">
                ← Kembali ke Dashboard
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="rounded-3xl bg-emerald-50 border border-emerald-200 p-4 text-sm text-emerald-700 shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="space-y-6">
        <div class="rounded-3xl bg-white shadow-xl overflow-hidden">
            <div class="p-6 border-b border-slate-200">
                <h2 class="text-xl font-bold text-slate-900">Pending</h2>
                <p class="text-sm text-slate-500 mt-1">Pesanan yang belum dikerjakan.</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50">
                            <th class="px-6 py-4 text-left text-sm font-semibold text-slate-900">Order ID</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-slate-900">Pelanggan</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-slate-900">Tanggal</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-slate-900">Metode Pembayaran</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-slate-900">Jumlah Item</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-slate-900">Total Harga</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-slate-900">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pendingOrders as $order)
                            <tr class="border-b border-slate-200 hover:bg-slate-50 transition">
                                <td class="px-6 py-4 text-sm text-slate-900 font-medium">#{{ $order['id'] }}</td>
                                <td class="px-6 py-4 text-sm text-slate-600">{{ $order['user_name'] ?? 'Unknown' }}</td>
                                <td class="px-6 py-4 text-sm text-slate-600">{{ $order['date'] }}</td>
                                <td class="px-6 py-4 text-sm text-slate-600">{{ $order['payment_method'] }}</td>
                                <td class="px-6 py-4 text-sm text-slate-600">
                                    @php
                                        $itemCount = collect($order['items'] ?? [])->sum('quantity');
                                    @endphp
                                    {{ $itemCount }} item
                                </td>
                                <td class="px-6 py-4 text-sm font-semibold text-blue-600">Rp {{ number_format($order['total_price']) }}</td>
                                <td class="px-6 py-4 text-sm">
                                    <span class="inline-flex rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-700">Pending</span>
                                    <form method="POST" action="/admin/orders/{{ $order['user_id'] }}/{{ $order['id'] }}/mark-done" class="inline-block">
                                        @csrf
                                        <button type="submit" class="mt-2 block rounded-full bg-green-600 px-3 py-1 text-xs font-semibold text-white hover:bg-green-700 transition">
                                            Kerjakan / Selesai
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <tr class="border-b border-slate-200 bg-slate-50/50">
                                <td colspan="7" class="px-6 py-3">
                                    <div class="text-xs text-slate-600">
                                        <p class="font-semibold mb-2">Detail Pesanan:</p>
                                        <ul class="space-y-1">
                                            @foreach($order['items'] ?? [] as $item)
                                                <li>- {{ $item['name'] }} x{{ $item['quantity'] }} = Rp {{ number_format($item['price'] * $item['quantity']) }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-8 text-center text-slate-500">Belum ada pesanan pending.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="rounded-3xl bg-white shadow-xl overflow-hidden">
            <div class="p-6 border-b border-slate-200">
                <h2 class="text-xl font-bold text-slate-900">Selesai</h2>
                <p class="text-sm text-slate-500 mt-1">Pesanan yang sudah dikerjakan.</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50">
                            <th class="px-6 py-4 text-left text-sm font-semibold text-slate-900">Order ID</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-slate-900">Pelanggan</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-slate-900">Tanggal</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-slate-900">Metode Pembayaran</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-slate-900">Jumlah Item</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-slate-900">Total Harga</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-slate-900">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($doneOrders as $order)
                            <tr class="border-b border-slate-200 hover:bg-slate-50 transition">
                                <td class="px-6 py-4 text-sm text-slate-900 font-medium">#{{ $order['id'] }}</td>
                                <td class="px-6 py-4 text-sm text-slate-600">{{ $order['user_name'] ?? 'Unknown' }}</td>
                                <td class="px-6 py-4 text-sm text-slate-600">{{ $order['date'] }}</td>
                                <td class="px-6 py-4 text-sm text-slate-600">{{ $order['payment_method'] }}</td>
                                <td class="px-6 py-4 text-sm text-slate-600">
                                    @php
                                        $itemCount = collect($order['items'] ?? [])->sum('quantity');
                                    @endphp
                                    {{ $itemCount }} item
                                </td>
                                <td class="px-6 py-4 text-sm font-semibold text-blue-600">Rp {{ number_format($order['total_price']) }}</td>
                                <td class="px-6 py-4 text-sm">
                                    <span class="inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">Selesai</span>
                                </td>
                            </tr>
                            <tr class="border-b border-slate-200 bg-slate-50/50">
                                <td colspan="7" class="px-6 py-3">
                                    <div class="text-xs text-slate-600">
                                        <p class="font-semibold mb-2">Detail Pesanan:</p>
                                        <ul class="space-y-1">
                                            @foreach($order['items'] ?? [] as $item)
                                                <li>- {{ $item['name'] }} x{{ $item['quantity'] }} = Rp {{ number_format($item['price'] * $item['quantity']) }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-8 text-center text-slate-500">Belum ada pesanan selesai.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection

