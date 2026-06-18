<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

Route::get('/', function (Request $request) {

    if (Auth::check() && Auth::user()->role === 'admin') {
        return redirect('/admin/dashboard');
    }

    $allowedCategories = [
        'stiker' => 'Stiker',
        'handmade craft' => 'Handmade Craft',
        'keychain' => 'Keychain',
        'gelang' => 'Gelang',
        'kalung' => 'Kalung',
    ];

    $selectedCategory = $request->category;
    $query = DB::table('products');

    if ($request->filled('search')) {
        $searchTerm = $request->search;
        $query->where('name', 'like', '%' . $searchTerm . '%')
            ->orderByRaw("CASE WHEN name = ? THEN 0 WHEN name LIKE ? THEN 1 ELSE 2 END", [$searchTerm, $searchTerm . '%']);
    }

    if ($request->filled('category') && array_key_exists($selectedCategory, $allowedCategories)) {
        if (DB::getSchemaBuilder()->hasColumn('products', 'category')) {
            $query->where('category', $selectedCategory);
        } else {
            $keywords = [
                'stiker' => ['stiker'],
                'handmade craft' => ['handmade', 'craft'],
                'keychain' => ['keychain'],
                'gelang' => ['gelang'],
                'kalung' => ['kalung'],
            ];
            $query->where(function ($q) use ($keywords, $selectedCategory) {
                foreach ($keywords[$selectedCategory] as $keyword) {
                    $q->orWhere('name', 'like', '%' . $keyword . '%');
                }
            });
        }
    }

    if ($request->sort == 'low') {
        $query->orderBy('price', 'asc');
    } elseif ($request->sort == 'high') {
        $query->orderBy('price', 'desc');
    }

    $products = $query->paginate(8)->withQueryString();

    $heroProduct = DB::table('products')->orderBy('updated_at', 'desc')->first();
    if (! $heroProduct) {
        $heroProduct = (object) [
            'id' => 0,
            'name' => 'Featured Aksesoris',
            'category' => 'stiker',
            'price' => 0,
            'image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQyGoyuiQLGsKRouysWGfrdFusw6fZOXkK_NQ&s',
            'description' => 'Pilih produk terbaik dari koleksi kami.'
        ];
    }

    if ($products->count() === 0 && ! $request->filled('search') && ! $request->filled('category') && ! $request->filled('sort')) {
        $products = collect([
            (object) [
                'id' => 1,
                'name' => 'Sticker Bubble Blue',
                'category' => 'stiker',
                'price' => 15000,
                'image' => 'https://via.placeholder.com/300x240?text=Stiker',
                'description' => 'Sticker lucu dengan desain bubble yang cocok untuk HP dan notebook.'
            ],
            (object) [
                'id' => 2,
                'name' => 'Handmade Craft Charm',
                'category' => 'handmade craft',
                'price' => 42000,
                'image' => 'https://via.placeholder.com/300x240?text=Handmade+Craft',
                'description' => 'Aksesoris handmade craft penuh warna, cocok untuk hadiah dan dekorasi.'
            ],
            (object) [
                'id' => 3,
                'name' => 'Minimal Keychain',
                'category' => 'keychain',
                'price' => 22000,
                'image' => 'https://via.placeholder.com/300x240?text=Keychain',
                'description' => 'Keychain simple bergaya bubble yang cocok untuk kunci dan tas.'
            ],
            (object) [
                'id' => 4,
                'name' => 'Gelang Biru Bubble',
                'category' => 'gelang',
                'price' => 38000,
                'image' => 'https://via.placeholder.com/300x240?text=Gelang',
                'description' => 'Gelang cantik dengan kombinasi warna biru dan aksen bubble.'
            ],
            (object) [
                'id' => 5,
                'name' => 'Kalung Charm',
                'category' => 'kalung',
                'price' => 47000,
                'image' => 'https://via.placeholder.com/300x240?text=Kalung',
                'description' => 'Kalung elegan dengan charm unik, perfect untuk gaya sehari-hari.'
            ],
        ]);
    }

    $cart = session()->get('cart', []);
    $cartTotalItems = collect($cart)->sum('quantity');
    $cartTotalPrice = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);
    $favoriteIds = Auth::check() ? session()->get('favorites.' . Auth::id(), []) : [];

    return view('home', compact('products', 'allowedCategories', 'selectedCategory', 'cart', 'cartTotalItems', 'cartTotalPrice', 'favoriteIds', 'heroProduct'));
});

/* ================= LOGIN ================= */

Route::get('/login', function () {
    return view('auth.login');
});

Route::post('/login', function (Request $request) {

    $login = $request->input('login');
    $password = $request->input('password');

    // cek apakah input email atau nama
    $field = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'name';

    if (Auth::attempt([$field => $login, 'password' => $password])) {
        return redirect('/');
    }

    return back()->with('error','Login gagal, cek lagi ya');
});

Route::get('/admin/login', function () {
    return view('admin.login');
});

Route::post('/admin/login', function (Request $request) {
    $credentials = $request->only('email', 'password');

    if (Auth::attempt($credentials)) {
        if (Auth::user() && Auth::user()->role === 'admin') {
            return redirect('/admin/dashboard');
        }

        Auth::logout();
        return back()->with('error','Hanya admin yang bisa masuk di sini.');
    }

    return back()->with('error','Login admin gagal, cek login dan password.');
});

Route::get('/admin/dashboard', function () {
    if (!Auth::check() || Auth::user()->role !== 'admin') {
        return redirect('/admin/login')->with('error', 'Hanya admin yang bisa akses.');
    }
    $orders = collect([]);
    // Ambil semua order history dari semua user
    $allOrders = [];
    $users = DB::table('users')->get();
    foreach ($users as $user) {
        $userOrders = session()->get('order_history.' . $user->id, []);
        foreach ($userOrders as $order) {
            $order['user_name'] = $user->name;
            $allOrders[] = $order;
        }
    }
    $orders = collect($allOrders)->sortByDesc('date');
    return view('admin.dashboard', compact('orders'));
});

Route::get('/admin/orders', function () {
    if (!Auth::check() || Auth::user()->role !== 'admin') {
        return redirect('/admin/login')->with('error', 'Hanya admin yang bisa akses.');
    }
    $allOrders = [];
    $users = DB::table('users')->get();
    foreach ($users as $user) {
        $userOrders = session()->get('order_history.' . $user->id, []);
        foreach ($userOrders as $order) {
            $order['user_name'] = $user->name;
            $order['user_id'] = $user->id;
            $allOrders[] = $order;
        }
    }

    $allOrders = collect($allOrders)->sortByDesc('date')->values();

    $pendingOrders = $allOrders->where(fn ($o) => ($o['status'] ?? 'pending') === 'pending')->values();
    $doneOrders = $allOrders->where(fn ($o) => ($o['status'] ?? 'pending') !== 'pending')->values();

    return view('admin.orders', [
        'pendingOrders' => $pendingOrders,
        'doneOrders' => $doneOrders,
    ]);
});

Route::post('/admin/orders/{userId}/{orderId}/mark-done', function ($userId, $orderId) {
    if (!Auth::check() || Auth::user()->role !== 'admin') {
        return redirect('/admin/login')->with('error', 'Hanya admin yang bisa akses.');
    }

    $orderHistoryKey = 'order_history.' . $userId;
    $orderHistory = session()->get($orderHistoryKey, []);

    foreach ($orderHistory as &$order) {
        if ((string)($order['id'] ?? '') === (string)$orderId) {
            $order['status'] = 'done';
            break;
        }
    }
    unset($order);

    session()->put($orderHistoryKey, $orderHistory);

    return redirect('/admin/orders')->with('success', 'Pesanan berhasil ditandai selesai!');
});

Route::post('/logout', function () {
    Auth::logout();
    return redirect('/');
});

Route::get('/cart', function () {
    if (Auth::check() && Auth::user()->role === 'admin') {
        return redirect('/admin/dashboard')->with('error', 'Admin tidak bisa mengakses keranjang.');
    }

    $cart = session()->get('cart', []);

    return view('cart', [
        'items' => collect($cart),
    ]);
});

Route::post('/cart/add/{id}', function ($id, Request $request) {
    if (Auth::check() && Auth::user()->role === 'admin') {
        return $request->expectsJson()
            ? response()->json(['success' => false, 'message' => 'Admin tidak bisa mengakses keranjang.'])
            : redirect('/admin/dashboard')->with('error', 'Admin tidak bisa mengakses keranjang.');
    }
    $query = DB::table('products');
    $product = $query->find($id);

    if (! $product) {
        $data = collect([
            (object) ['id' => 1, 'name' => 'Sticker Bubble Blue', 'price' => 15000],
            (object) ['id' => 2, 'name' => 'Handmade Craft Charm', 'price' => 42000],
            (object) ['id' => 3, 'name' => 'Minimal Keychain', 'price' => 22000],
            (object) ['id' => 4, 'name' => 'Gelang Biru Bubble', 'price' => 38000],
            (object) ['id' => 5, 'name' => 'Kalung Charm', 'price' => 47000],
        ]);
        $product = $data->firstWhere('id', $id);
    }

    if (! $product) {
        if ($request->expectsJson()) {
            return response()->json(['success' => false, 'message' => 'Produk tidak ditemukan.'], 404);
        }
        return back()->with('error', 'Produk tidak ditemukan.');
    }

    $cart = session()->get('cart', []);
    $cart[$id] = [
        'id' => $id,
        'name' => $product->name,
        'price' => $product->price,
        'quantity' => isset($cart[$id]) ? $cart[$id]['quantity'] + 1 : 1,
        'image' => $product->image ?? null,
        'description' => $product->description ?? '',
        'category' => $product->category ?? '',
        'stock' => $product->stock ?? '',
    ];

    session(['cart' => $cart]);
    $cartCount = collect($cart)->sum('quantity');

    if ($request->expectsJson()) {
        return response()->json(['success' => true, 'cartCount' => $cartCount]);
    }
    return redirect('/cart')->with('success', 'Produk ditambahkan ke keranjang!');
});

Route::post('/cart/remove/{id}', function ($id, Request $request) {
    if (Auth::check() && Auth::user()->role === 'admin') {
        return $request->expectsJson()
            ? response()->json(['success' => false, 'message' => 'Admin tidak bisa mengakses keranjang.'])
            : redirect('/admin/dashboard')->with('error', 'Admin tidak bisa mengakses keranjang.');
    }
    $cart = session()->get('cart', []);
    if (isset($cart[$id])) {
        unset($cart[$id]);
        session(['cart' => $cart]);
    }

    if ($request->expectsJson()) {
        return response()->json(['success' => true, 'cartCount' => collect($cart)->sum('quantity')]);
    }

    return redirect('/cart')->with('success', 'Produk berhasil dihapus dari keranjang.');
});

Route::post('/cart/increment/{id}', function ($id, Request $request) {
    if (Auth::check() && Auth::user()->role === 'admin') {
        return $request->expectsJson()
            ? response()->json(['success' => false, 'message' => 'Admin tidak bisa mengakses keranjang.'])
            : redirect('/admin/dashboard')->with('error', 'Admin tidak bisa mengakses keranjang.');
    }
    $query = DB::table('products');
    $product = $query->find($id);

    if (! $product) {
        return $request->expectsJson()
            ? response()->json(['success' => false, 'message' => 'Produk tidak ditemukan.'], 404)
            : back()->with('error', 'Produk tidak ditemukan.');
    }

    $cart = session()->get('cart', []);

    if (! isset($cart[$id])) {
        $cart[$id] = [
            'id' => $id,
            'name' => $product->name,
            'price' => $product->price,
            'quantity' => 1,
            'image' => $product->image ?? null,
            'description' => $product->description ?? '',
            'category' => $product->category ?? '',
            'stock' => $product->stock ?? '',
        ];
    } else {
        $cart[$id]['quantity'] = (int) $cart[$id]['quantity'] + 1;
    }

    session(['cart' => $cart]);

    $cartCount = collect($cart)->sum('quantity');

    if ($request->expectsJson()) {
        return response()->json(['success' => true, 'cartCount' => $cartCount]);
    }

    return redirect('/cart')->with('success', 'Produk ditambahkan ke keranjang!');
});

Route::post('/cart/decrement/{id}', function ($id, Request $request) {
    if (Auth::check() && Auth::user()->role === 'admin') {
        return $request->expectsJson()
            ? response()->json(['success' => false, 'message' => 'Admin tidak bisa mengakses keranjang.'])
            : redirect('/admin/dashboard')->with('error', 'Admin tidak bisa mengakses keranjang.');
    }
    $cart = session()->get('cart', []);

    if (! isset($cart[$id])) {
        return $request->expectsJson()
            ? response()->json(['success' => false, 'message' => 'Produk tidak ada di keranjang.'], 404)
            : back()->with('error', 'Produk tidak ada di keranjang.');
    }

    $cart[$id]['quantity'] = (int) $cart[$id]['quantity'] - 1;

    if ($cart[$id]['quantity'] <= 0) {
        unset($cart[$id]);
    }

    session(['cart' => $cart]);

    $cartCount = collect($cart)->sum('quantity');

    if ($request->expectsJson()) {
        return response()->json(['success' => true, 'cartCount' => $cartCount]);
    }

    return redirect('/cart')->with('success', 'Produk diperbarui di keranjang.');
});

Route::post('/cart/remove-selected', function (Request $request) {
    if (Auth::check() && Auth::user()->role === 'admin') {
        return $request->expectsJson()
            ? response()->json(['success' => false, 'message' => 'Admin tidak bisa mengakses keranjang.'])
            : redirect('/admin/dashboard')->with('error', 'Admin tidak bisa mengakses keranjang.');
    }
    $request->validate([
        'ids' => 'required|array|min:1',
        'ids.*' => 'required|integer',
    ]);

    $ids = array_map('intval', $request->input('ids', []));
    $cart = session()->get('cart', []);

    foreach ($ids as $id) {
        if (isset($cart[$id])) {
            unset($cart[$id]);
        }
    }

    session(['cart' => $cart]);

    $cartCount = collect($cart)->sum('quantity');

    return response()->json(['success' => true, 'cartCount' => $cartCount]);
});

Route::post('/checkout', function (Request $request) {
    if (! Auth::check()) {
        return back()->with('error', 'Silakan login terlebih dahulu untuk checkout.')->with('login_required', true);
    }

    $request->validate([
        'payment_method' => 'required|in:dana,paypal,qris',
        'checkout_items' => 'required|array|min:1',
        'checkout_items.*' => 'required|integer',
    ], [
        'checkout_items.required' => 'Pilih minimal satu item untuk checkout.',
    ]);

    $cart = session()->get('cart', []);
    if (empty($cart)) {
        return redirect('/cart')->with('error', 'Keranjang kosong, tambahkan produk dulu.');
    }

    $selectedIds = array_map('intval', $request->input('checkout_items', []));
    $selectedIds = array_values(array_unique($selectedIds));
    $selectedItems = collect($cart)->filter(fn($item) => in_array($item['id'], $selectedIds))->values()->all();

    if (empty($selectedItems)) {
        return back()->with('error', 'Pilih minimal satu item yang valid untuk checkout.');
    }

    $remainingCart = collect($cart)->reject(fn($item) => in_array($item['id'], $selectedIds))->toArray();

    $paymentNames = [
        'dana' => 'Dana',
        'paypal' => 'PayPal',
        'qris' => 'QRIS',
    ];

    $totalPrice = collect($selectedItems)->sum(fn($item) => $item['price'] * $item['quantity']);
    $methodName = $paymentNames[$request->payment_method] ?? 'Metode pembayaran';

    // Kurangi stok produk hanya untuk item yang dibayar
    foreach ($selectedItems as $item) {
        DB::table('products')->where('id', $item['id'])->decrement('stock', $item['quantity']);
    }

    if (Auth::check()) {
        $order = [
            'id' => (string) (now()->timestamp . rand(100, 999)),
            'date' => now()->format('d M Y H:i'),
            'payment_method' => $methodName,
            'total_price' => $totalPrice,
            'items' => $selectedItems,
            'status' => 'pending',
        ];

        $orderHistory = session()->get('order_history.' . Auth::id(), []);
        $orderHistory[] = $order;
        session()->put('order_history.' . Auth::id(), $orderHistory);
    }


    session(['cart' => $remainingCart]);

    if ($request->payment_method === 'dana') {
        return redirect('https://www.dana.id/');
    } elseif ($request->payment_method === 'paypal') {
        return redirect('https://www.paypal.com/');
    } else {
        return view('checkout-success', [
            'paymentMethod' => $methodName,
            'totalPrice' => $totalPrice,
        ]);
    }
});

Route::get('/admin/products', function () {
    if (!Auth::check() || Auth::user()->role !== 'admin') {
        return redirect('/admin/login')->with('error', 'Hanya admin yang bisa akses.');
    }
    $products = DB::table('products')->paginate(10);
    if ($products->count() === 0) {
        $products = collect([
            (object) ['id' => 1, 'name' => 'Sticker Bubble Blue', 'category' => 'stiker', 'price' => 15000, 'stock' => 10, 'description' => 'Sticker lucu dengan desain bubble'],
            (object) ['id' => 2, 'name' => 'Handmade Craft Charm', 'category' => 'handmade craft', 'price' => 42000, 'stock' => 5, 'description' => 'Aksesoris handmade craft penuh warna'],
            (object) ['id' => 3, 'name' => 'Minimal Keychain', 'category' => 'keychain', 'price' => 22000, 'stock' => 15, 'description' => 'Keychain simple bergaya bubble'],
            (object) ['id' => 4, 'name' => 'Gelang Biru Bubble', 'category' => 'gelang', 'price' => 38000, 'stock' => 8, 'description' => 'Gelang cantik dengan kombinasi warna biru'],
            (object) ['id' => 5, 'name' => 'Kalung Charm', 'category' => 'kalung', 'price' => 47000, 'stock' => 6, 'description' => 'Kalung elegan dengan charm unik'],
        ]);
    }
    return view('admin.products', compact('products'));
});

Route::get('/admin/products/create', function () {
    if (!Auth::check() || Auth::user()->role !== 'admin') {
        return redirect('/admin/login')->with('error', 'Hanya admin yang bisa akses.');
    }
    return view('admin.product-form');
});

Route::post('/admin/products', function (Request $request) {
    if (!Auth::check() || Auth::user()->role !== 'admin') {
        return redirect('/admin/login')->with('error', 'Hanya admin yang bisa akses.');
    }
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'category' => 'required|in:stiker,handmade craft,keychain,gelang,kalung',
        'price' => 'required|numeric|min:1',
        'stock' => 'required|numeric|min:0',
        'description' => 'nullable|string',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'image_url' => 'nullable|url',
    ]);

    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('products', 'public');
        $validated['image'] = $imagePath;
    } elseif ($request->filled('image_url')) {
        $validated['image'] = $request->input('image_url');
    }
    unset($validated['image_url']);

    $schema = DB::getSchemaBuilder();
    if ($schema->hasColumn('products', 'category_id')) {
        $categoryMap = [
            'stiker' => 1,
            'handmade craft' => 2,
            'keychain' => 3,
            'gelang' => 4,
            'kalung' => 5,
        ];
        $validated['category_id'] = $categoryMap[$validated['category']] ?? null;
        if (!$schema->hasColumn('products', 'category')) {
            unset($validated['category']);
        }
    }

    // Keep only columns that actually exist in the products table
    foreach ($validated as $k => $v) {
        if (! $schema->hasColumn('products', $k)) {
            unset($validated[$k]);
        }
    }

    if ($schema->hasColumn('products', 'created_at')) {
        $validated['created_at'] = now();
    }
    if ($schema->hasColumn('products', 'updated_at')) {
        $validated['updated_at'] = now();
    }

    if (!empty($validated)) {
        DB::table('products')->insert($validated);
        if ($request->input('from') === 'dashboard') {
            return redirect('/admin/dashboard')->with('success', 'Produk berhasil ditambahkan!');
        }
        return redirect('/admin/products')->with('success', 'Produk berhasil ditambahkan!');
    }

    if ($request->input('from') === 'dashboard') {
        return redirect('/admin/dashboard')->with('error', 'Tidak ada field valid untuk ditambahkan ke tabel produk.');
    }

    return redirect('/admin/products')->with('error', 'Tidak ada field valid untuk ditambahkan ke tabel produk.');
});

Route::get('/admin/products/{id}', function ($id) {
    if (!Auth::check() || Auth::user()->role !== 'admin') {
        return redirect('/admin/login')->with('error', 'Hanya admin yang bisa akses.');
    }

    return redirect("/admin/products/{$id}/edit");
});

Route::get('/admin/products/{id}/edit', function ($id) {
    if (!Auth::check() || Auth::user()->role !== 'admin') {
        return redirect('/admin/login')->with('error', 'Hanya admin yang bisa akses.');
    }
    $product = DB::table('products')->find($id) ?: (object) ['id' => $id, 'name' => '', 'category' => '', 'price' => 0, 'stock' => 0, 'description' => ''];
    return view('admin.product-form', compact('product'));
});

Route::put('/admin/products/{id}', function ($id, Request $request) {
    if (!Auth::check() || Auth::user()->role !== 'admin') {
        return redirect('/admin/login')->with('error', 'Hanya admin yang bisa akses.');
    }

    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'category' => 'required|in:stiker,handmade craft,keychain,gelang,kalung',
        'price' => 'required|numeric|min:1',
        'stock' => 'required|numeric|min:0',
        'description' => 'nullable|string',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'image_url' => 'nullable|url',
    ]);

    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('products', 'public');
        $validated['image'] = $imagePath;
    } elseif ($request->filled('image_url')) {
        $validated['image'] = $request->input('image_url');
    } else {
        unset($validated['image']);
    }
    unset($validated['image_url']);

    $schema = DB::getSchemaBuilder();
    if ($schema->hasColumn('products', 'category_id')) {
        $categoryMap = [
            'stiker' => 1,
            'handmade craft' => 2,
            'keychain' => 3,
            'gelang' => 4,
            'kalung' => 5,
        ];
        $validated['category_id'] = $categoryMap[$validated['category']] ?? null;
        if (!$schema->hasColumn('products', 'category')) {
            unset($validated['category']);
        }
    }

    // Keep only columns that actually exist in the products table
    foreach ($validated as $k => $v) {
        if (! $schema->hasColumn('products', $k)) {
            unset($validated[$k]);
        }
    }

    if ($schema->hasColumn('products', 'updated_at')) {
        $validated['updated_at'] = now();
    }

    $from = $request->input('from');
    $redirectTo = $from === 'dashboard' ? '/admin/dashboard' : '/admin/products';

    if (!empty($validated)) {
        DB::table('products')->where('id', $id)->update($validated);
        return redirect($redirectTo)->with('success', 'Produk berhasil diperbarui!');
    }

    return redirect($redirectTo)->with('warning', 'Tidak ada field valid untuk diperbarui pada tabel produk.');
});

Route::delete('/admin/products/{id}', function ($id, Request $request) {
    if (!Auth::check() || Auth::user()->role !== 'admin') {
        return redirect('/admin/login')->with('error', 'Hanya admin yang bisa akses.');
    }

    DB::table('products')->where('id', $id)->delete();

    $from = $request->input('from');
    $redirectTo = $from === 'dashboard' ? '/admin/dashboard' : '/admin/products';

    return redirect($redirectTo)->with('success', 'Produk berhasil dihapus!');
});

Route::post('/admin/products/delete-selected', function (Request $request) {
    if (!Auth::check() || Auth::user()->role !== 'admin') {
        return redirect('/admin/login')->with('error', 'Hanya admin yang bisa akses.');
    }

    $request->validate([
        'ids' => 'required|array|min:1',
        'ids.*' => 'required|integer',
    ]);

    $ids = array_map('intval', $request->input('ids', []));

    DB::table('products')->whereIn('id', $ids)->delete();

    $from = $request->input('from');
    $redirectTo = $from === 'dashboard' ? '/admin/dashboard' : '/admin/products';

    return redirect($redirectTo)->with('success', 'Produk berhasil dihapus!');
});

Route::get('/favorites', function () {
    if (Auth::check() && Auth::user()->role === 'admin') {
        return redirect('/admin/dashboard')->with('error', 'Admin tidak bisa mengakses favorit.');
    }

    if (!Auth::check()) {
        return redirect('/login')->with('error', 'Silakan login untuk melihat favorit.');
    }
    $favorites = session()->get('favorites.' . Auth::id(), []);

    $fallbackProducts = collect([
        (object) ['id' => 1, 'name' => 'Sticker Bubble Blue', 'category' => 'stiker', 'price' => 15000, 'stock' => 10, 'image' => 'https://via.placeholder.com/300x240?text=Stiker', 'description' => 'Sticker lucu dengan desain bubble yang cocok untuk HP dan notebook.'],
        (object) ['id' => 2, 'name' => 'Handmade Craft Charm', 'category' => 'handmade craft', 'price' => 42000, 'stock' => 5, 'image' => 'https://via.placeholder.com/300x240?text=Handmade+Craft', 'description' => 'Aksesoris handmade craft penuh warna, cocok untuk hadiah dan dekorasi.'],
        (object) ['id' => 3, 'name' => 'Minimal Keychain', 'category' => 'keychain', 'price' => 22000, 'stock' => 15, 'image' => 'https://via.placeholder.com/300x240?text=Keychain', 'description' => 'Keychain simple bergaya bubble yang cocok untuk kunci dan tas.'],
        (object) ['id' => 4, 'name' => 'Gelang Biru Bubble', 'category' => 'gelang', 'price' => 38000, 'stock' => 8, 'image' => 'https://via.placeholder.com/300x240?text=Gelang', 'description' => 'Gelang cantik dengan kombinasi warna biru dan aksen bubble.'],
        (object) ['id' => 5, 'name' => 'Kalung Charm', 'category' => 'kalung', 'price' => 47000, 'stock' => 6, 'image' => 'https://via.placeholder.com/300x240?text=Kalung', 'description' => 'Kalung elegan dengan charm unik, perfect untuk gaya sehari-hari.'],
    ]);

    $categoryMap = [
        1 => 'stiker',
        2 => 'handmade craft',
        3 => 'keychain',
        4 => 'gelang',
        5 => 'kalung',
    ];

    $detectCategory = function ($product) use ($categoryMap) {
        if (!empty($product->category)) {
            return $product->category;
        }

        if (isset($product->category_id)) {
            return $categoryMap[$product->category_id] ?? 'pernak-pernik';
        }

        $lowerName = strtolower($product->name ?? '');

        if (str_contains($lowerName, 'stiker')) {
            return 'stiker';
        }
        if (str_contains($lowerName, 'handmade') || str_contains($lowerName, 'craft')) {
            return 'handmade craft';
        }
        if (str_contains($lowerName, 'keychain')) {
            return 'keychain';
        }
        if (str_contains($lowerName, 'gelang')) {
            return 'gelang';
        }
        if (str_contains($lowerName, 'kalung')) {
            return 'kalung';
        }

        return 'pernak-pernik';
    };

    $cart = session()->get('cart', []);
    $cartQuantities = collect($cart)->mapWithKeys(fn($item, $id) => [(string) $id => $item['quantity']])->all();

    $products = collect($favorites)->map(function ($id) use ($fallbackProducts) {
        $product = DB::table('products')->find($id);
        if ($product) {
            return $product;
        }
        return $fallbackProducts->firstWhere('id', $id);
    })->filter()->map(function ($product) use ($detectCategory) {
        $product->category = $detectCategory($product);
        $product->stock = $product->stock ?? 10;
        $product->description = $product->description ?? 'Pernak-pernik yang lucu dan nyaman untuk gaya sehari-hari.';
        $product->image = $product->image ?: 'https://via.placeholder.com/300x240';
        return $product;
    });

    return view('favorites', compact('products', 'cartQuantities'));
});

Route::post('/favorites/add/{id}', function ($id) {
    if (Auth::check() && Auth::user()->role === 'admin') {
        return response()->json(['success' => false, 'message' => 'Admin tidak bisa mengakses favorit.']);
    }

    if (!Auth::check()) {
        return response()->json(['success' => false, 'message' => 'Login required']);
    }
    $favorites = session()->get('favorites.' . Auth::id(), []);
    if (!in_array($id, $favorites)) {
        $favorites[] = $id;
        session()->put('favorites.' . Auth::id(), $favorites);
    }
    return response()->json(['success' => true]);
});

Route::post('/favorites/remove/{id}', function ($id) {
    if (Auth::check() && Auth::user()->role === 'admin') {
        return response()->json(['success' => false, 'message' => 'Admin tidak bisa mengakses favorit.']);
    }

    if (!Auth::check()) {
        return response()->json(['success' => false, 'message' => 'Login required']);
    }
    $favorites = session()->get('favorites.' . Auth::id(), []);
    $favorites = array_diff($favorites, [$id]);
    session()->put('favorites.' . Auth::id(), array_values($favorites));
    return response()->json(['success' => true]);
});
/*
|--------------------------------------------------------------------------
| REGISTER
|--------------------------------------------------------------------------
*/

// HALAMAN REGISTER
Route::get('/register', function () {
    return view('auth.register');
});

// PROSES REGISTER
Route::post('/register', function (Request $request) {

    // validasi sederhana
    if (!$request->name || !$request->email || !$request->password) {
        return back()->with('error','Semua field wajib diisi');
    }

    // simpan user
    DB::table('users')->insert([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role' => 'user'
    ]);

    return redirect('/login')->with('success','Akun berhasil dibuat!');
});


