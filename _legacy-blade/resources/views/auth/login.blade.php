<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập · Quản trị Bộ Công an</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; -webkit-font-smoothing: antialiased; }
        .font-display { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; font-weight: 800; letter-spacing: -0.035em; }
        .login-bg {
            background:
                linear-gradient(135deg, rgba(13,25,41,.85) 0%, rgba(74,6,14,.78) 50%, rgba(122,7,18,.85) 100%),
                url('/images/banners/ho-chi-minh-mausoleum.jpg') center/cover no-repeat;
        }
    </style>
</head>
<body class="min-h-screen login-bg flex items-center justify-center p-4">

    <div class="w-full max-w-md">
        <div class="text-center mb-6">
            <div class="inline-flex items-center justify-center mb-5">
                <img src="/images/emblem/cand-emblem.svg" alt="" class="w-20 h-20 drop-shadow-2xl">
            </div>
            <h1 class="font-display text-3xl text-white">Cổng Quản trị</h1>
            <p class="text-white/80 text-sm mt-1">Bộ Công an Việt Nam</p>
        </div>

        <div class="bg-white shadow-2xl rounded-md overflow-hidden">
            <div class="h-1 bg-gradient-to-r from-[#a8071a] via-[#d4a017] to-[#a8071a]"></div>
            <div class="p-8">
                <h2 class="text-xl font-bold text-slate-900">Đăng nhập</h2>
                <p class="text-sm text-slate-500 mt-1">Vui lòng đăng nhập để tiếp tục</p>

                @if($errors->any())
                <div class="mt-4 p-3 rounded-md bg-rose-50 border-l-4 border-rose-500 text-rose-800 text-sm">
                    <i class="fa-solid fa-triangle-exclamation mr-2"></i>{{ $errors->first() }}
                </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Email</label>
                        <div class="relative">
                            <i class="fa-solid fa-envelope absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400"></i>
                            <input type="email" name="email" value="{{ old('email', 'admin@bocongan.gov.vn') }}" required autofocus
                                   class="w-full pl-10 pr-3 py-3 border border-slate-300 rounded-md focus:outline-none focus:border-[#a8071a] focus:ring-2 focus:ring-[#a8071a]/10 text-sm">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Mật khẩu</label>
                        <div class="relative">
                            <i class="fa-solid fa-lock absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400"></i>
                            <input type="password" name="password" required
                                   class="w-full pl-10 pr-3 py-3 border border-slate-300 rounded-md focus:outline-none focus:border-[#a8071a] focus:ring-2 focus:ring-[#a8071a]/10 text-sm">
                        </div>
                    </div>
                    <label class="flex items-center gap-2 text-sm text-slate-700">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded border-slate-300 text-[#a8071a] focus:ring-[#a8071a]">
                        Ghi nhớ đăng nhập
                    </label>
                    <button class="w-full py-3 bg-[#a8071a] hover:bg-[#7a0712] text-white font-semibold rounded-md transition shadow-md hover:shadow-lg">
                        <i class="fa-solid fa-arrow-right-to-bracket mr-2"></i>Đăng nhập
                    </button>
                </form>

                <div class="mt-6 pt-5 border-t border-slate-200 text-xs text-slate-500 text-center leading-relaxed">
                    Tài khoản demo: <code class="bg-slate-100 px-1.5 py-0.5 rounded">admin@bocongan.gov.vn</code> / <code class="bg-slate-100 px-1.5 py-0.5 rounded">admin123</code>
                </div>
            </div>
        </div>

        <div class="text-center mt-6 text-white/70 text-xs">
            <a href="{{ route('home') }}" class="hover:text-white"><i class="fa-solid fa-arrow-left mr-1"></i>Quay về trang chủ</a>
            <span class="mx-3">·</span>
            © 2026 Bộ Công an Việt Nam
        </div>
    </div>

</body>
</html>
