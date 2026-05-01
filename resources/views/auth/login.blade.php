<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập - NhaxaVN Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;900&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@0.344.0/dist/umd/lucide.min.js"></script>
    <style>body { font-family: 'Roboto', sans-serif; }</style>
</head>
<body class="bg-[#0c1427] min-h-screen flex items-center justify-center">

<div class="w-full max-w-md px-6">
    <div class="text-center mb-8">
        <h1 class="text-3xl font-black text-white tracking-tight">
            Nhaxa<span class="text-transparent bg-clip-text bg-gradient-to-r from-teal-400 to-emerald-300">VN</span>
        </h1>
        <p class="text-gray-500 text-sm mt-1">Quản trị hệ thống</p>
    </div>

    <div class="bg-white rounded-xl shadow-2xl p-8">
        <h2 class="text-xl font-bold text-slate-800 mb-6">Đăng nhập</h2>

        @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-4 text-sm">
            {{ $errors->first() }}
        </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Mật khẩu</label>
                <input type="password" name="password" required
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 text-sm">
            </div>
            <div class="flex items-center">
                <input type="checkbox" name="remember" id="remember" class="w-4 h-4 text-teal-600 border-gray-300 rounded">
                <label for="remember" class="ml-2 text-sm text-slate-600">Ghi nhớ đăng nhập</label>
            </div>
            <button type="submit" class="w-full bg-teal-700 hover:bg-teal-800 text-white font-medium py-2.5 rounded-lg transition-colors text-sm">
                Đăng nhập
            </button>
        </form>
    </div>

    <p class="text-center text-gray-600 text-xs mt-6">Copyright &copy; {{ date('Y') }} NhaxaVN</p>
</div>

<script>lucide.createIcons();</script>
</body>
</html>
