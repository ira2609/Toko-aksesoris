<div class="bg-white p-3 rounded-xl shadow hover:shadow-lg transition">

    <img src="{{ $product->image ?? 'https://via.placeholder.com/200' }}"
        class="rounded-lg mb-2 w-full">

    <h2 class="font-semibold text-sm">
        {{ $product->name }}
    </h2>

    <p class="text-orange-500 font-bold">
        Rp {{ number_format($product->price) }}
    </p>

    <form action="/cart/add/{{ $product->id }}" method="POST" class="mt-2">
        @csrf
        <button class="bg-orange-500 text-white px-2 py-1 rounded w-full">
            + Keranjang
        </button>
    </form>

</div>