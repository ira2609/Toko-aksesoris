<!DOCTYPE html>
<html>
<head>
    <title>Login - Charmify</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-gradient-to-br from-sky-100 via-white to-blue-100 flex items-center justify-center overflow-hidden">

<div class="absolute inset-0 pointer-events-none">
    <div class="absolute -left-16 top-14 w-44 h-44 rounded-full bg-sky-200 opacity-70 blur-2xl"></div>
    <div class="absolute right-10 top-24 w-56 h-56 rounded-full bg-blue-200 opacity-60 blur-2xl"></div>
    <div class="absolute left-1/2 bottom-10 w-40 h-40 rounded-full bg-indigo-200 opacity-70 blur-2xl"></div>
</div>

<div class="relative w-full max-w-md p-6 bg-white/95 backdrop-blur-xl rounded-[36px] border border-white shadow-2xl group">
    <div class="mb-6 text-center">
        <a href="/admin/login" class="inline-block" title="Masuk ke login admin">
            <div class="inline-flex items-center justify-center w-14 h-14 rounded-3xl bg-blue-500 text-white text-2xl shadow-lg mx-auto mb-4">✦</div>
            <h2 class="text-3xl font-bold text-slate-900">Masuk</h2>
        </a>
        <p class="text-sm text-slate-500 mt-1">Masuk ke akun Charmify-mu.</p>
    </div>

    @if(session('success'))
        <div class="rounded-3xl bg-emerald-50 border border-emerald-200 p-4 text-sm text-emerald-700 mb-4 shadow-sm">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="rounded-3xl bg-rose-50 border border-rose-200 p-4 text-sm text-rose-700 mb-4 shadow-sm">
            {{ session('error') }}
        </div>
    @endif

    <form method="POST" action="/login" class="space-y-4">
        @csrf

        <div class="space-y-2">
            <label class="text-sm font-medium text-slate-700">Email atau Nama</label>
            <input type="text" name="login" placeholder="Email atau Nama"
                class="w-full border border-slate-200 bg-slate-50 px-4 py-3 rounded-3xl shadow-sm focus:border-blue-300 focus:ring-blue-200 focus:ring-2 outline-none" required>
        </div>

        <div class="space-y-2 relative">
            <label class="text-sm font-medium text-slate-700">Password</label>
            <input type="password" name="password" id="password"
                placeholder="Password"
                class="w-full border border-slate-200 bg-slate-50 px-4 py-3 rounded-3xl shadow-sm focus:border-blue-300 focus:ring-blue-200 focus:ring-2 outline-none pr-12" required>

            <button type="button" onclick="togglePassword()" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-500 hover:text-slate-700">
                <svg id="eyeOpen" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-5 h-5 text-blue-500">
                    <path fill="currentColor" d="M12 4.5c-4.47 0-8.27 2.79-9.64 6.75 1.37 3.96 5.17 6.75 9.64 6.75s8.27-2.79 9.64-6.75C20.27 7.29 16.47 4.5 12 4.5zm0 11c-2.42 0-4.5-1.98-4.5-4.5S9.58 6.5 12 6.5s4.5 1.98 4.5 4.5-2.08 4.5-4.5 4.5zm0-7.5a3 3 0 100 6 3 3 0 000-6z"/>
                </svg>
                <svg id="eyeClosed" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-5 h-5 text-blue-500 hidden">
                    <path fill="currentColor" d="M12 6c-5 0-9.27 3.11-11 7.5 1.63 3.78 6 7.5 11 7.5 1.95 0 3.82-.45 5.5-1.26l2.13 2.13 1.41-1.41L4.41 4.22 3 5.63l2.01 2.01C4.42 8.8 3.08 10.8 2 12.5 3.73 16.89 8 20 12 20c4 0 8.27-3.11 11-7.5-.92-2.12-2.32-3.98-4.12-5.4l1.45-1.45-1.41-1.41-1.45 1.45C16.45 6.4 14.29 6 12 6zm0 12c-3.38 0-6.45-1.9-8.22-4.75.82-1.44 1.96-2.7 3.3-3.73l1.42 1.42C8.06 11.9 10 13 12 13c.74 0 1.44-.15 2.08-.42l1.44 1.44C15.28 14.78 13.69 15 12 15zm6.45-2.89l-1.42-1.42C16.94 10.1 15 9 12 9c-.74 0-1.44.15-2.08.42L8.48 7.98C9.95 7.36 11.92 7 14 7c2.9 0 5.34 1.77 6.45 4.11z"/>
                </svg>
            </button>
        </div>

        <button class="w-full rounded-3xl bg-blue-500 text-white py-3 font-semibold shadow-lg hover:bg-blue-600 transition">Login</button>
    </form>

    <p class="text-center text-sm text-slate-500 mt-5">Belum punya akun? <a href="/register" class="text-blue-500 font-semibold">Daftar sekarang</a></p>

    <div class="mt-4 text-center opacity-0 group-hover:opacity-100 transition text-xs text-slate-400">Klik judul untuk masuk admin</div>
</div>

<script>
function togglePassword() {
    const pass = document.getElementById('password');
    const eyeOpen = document.getElementById('eyeOpen');
    const eyeClosed = document.getElementById('eyeClosed');

    if (pass.type === 'password') {
        pass.type = 'text';
        eyeOpen.classList.add('hidden');
        eyeClosed.classList.remove('hidden');
    } else {
        pass.type = 'password';
        eyeOpen.classList.remove('hidden');
        eyeClosed.classList.add('hidden');
    }
}
</script>

</body>
</html>