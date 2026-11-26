<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin | Portofolio Ismail</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace'],
                    },
                    colors: {
                        dark: { 950: '#07090E', 900: '#0B0F17', 850: '#101622', 800: '#151D2C' },
                        primary: { 400: '#818CF8', 500: '#6366F1', 600: '#4F46E5' }
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #07090E; color: #E2E8F0; }
        .glass-card {
            background: rgba(16, 22, 34, 0.85);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">
    <div class="glass-card rounded-3xl max-w-md w-full p-8 shadow-2xl">
        <div class="text-center mb-6">
            <div class="w-12 h-12 rounded-2xl bg-primary-600/20 border border-primary-500/30 text-primary-400 flex items-center justify-center mx-auto mb-4">
                <i data-lucide="shield-check" class="w-6 h-6"></i>
            </div>
            <h1 class="text-2xl font-bold text-white">Login Khusus Admin</h1>
            <p class="text-xs text-slate-400 mt-1">Masuk sebagai Admin untuk mengedit, menambah, dan menghapus foto serta deskripsi. Pengunjung (User) tidak perlu login.</p>
        </div>

        @if($errors->any())
            <div class="mb-6 p-3.5 rounded-xl bg-red-950/80 border border-red-500/40 text-red-200 text-xs">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-mono uppercase text-slate-300 mb-1.5">Email Admin</label>
                <input type="email" name="email" value="{{ old('email', 'admin@ismail.dev') }}" required
                    class="w-full px-4 py-3 rounded-xl bg-dark-900 border border-white/10 text-white text-sm focus:outline-none focus:border-primary-500">
            </div>

            <div>
                <label class="block text-xs font-mono uppercase text-slate-300 mb-1.5">Password</label>
                <input type="password" name="password" value="admin123" required placeholder="••••••••"
                    class="w-full px-4 py-3 rounded-xl bg-dark-900 border border-white/10 text-white text-sm focus:outline-none focus:border-primary-500">
            </div>

            <button type="submit"
                class="w-full py-3.5 rounded-xl font-semibold text-white bg-primary-600 hover:bg-primary-500 transition-all text-sm flex items-center justify-center gap-2">
                <i data-lucide="log-in" class="w-4 h-4"></i>
                <span>Masuk sebagai Admin</span>
            </button>
        </form>

        <div class="mt-6 pt-6 border-t border-white/10 text-center">
            <a href="{{ route('home') }}" class="w-full py-3 rounded-xl bg-dark-900 hover:bg-dark-800 border border-white/10 text-xs font-semibold text-slate-300 hover:text-white inline-flex items-center justify-center gap-2 transition-all">
                <i data-lucide="eye" class="w-4 h-4 text-emerald-400"></i>
                <span>Lanjut sebagai User / Pengunjung (Tanpa Login)</span>
            </a>
        </div>
    </div>
    <script>lucide.createIcons();</script>
</body>
</html>
