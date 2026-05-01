<!DOCTYPE html>
<html lang="vi" x-data="{ darkMode: localStorage.getItem('darkMode') === 'true' }" x-init="$watch('darkMode', val => localStorage.setItem('darkMode', val))" :class="{ 'dark': darkMode }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') - NhaxaVN</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;900&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@0.344.0/dist/umd/lucide.min.js"></script>
    <script defer src="https://unpkg.com/alpinejs@3.14.8/dist/cdn.min.js"></script>
    <style>
        body { font-family: 'Roboto', sans-serif; }
        .sidebar-link { transition: all 0.3s ease; }
        .sidebar-link:hover, .sidebar-link.active { color: #ffffff; background-color: rgba(255,255,255,0.08); }
    </style>
</head>
<body class="bg-[#F7F7F7] dark:bg-[#1a1f2e]" x-data="{ sidebarOpen: false }">

<div class="flex h-screen overflow-hidden">

    <!-- Mobile Overlay -->
    <div x-show="sidebarOpen" x-transition.opacity @click="sidebarOpen = false" class="fixed inset-0 bg-black/50 z-20 md:hidden"></div>

    <!-- Sidebar -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed md:static md:translate-x-0 w-64 bg-[#0c1427] text-[#8e9bb2] flex-shrink-0 flex flex-col transition-all duration-300 z-30 h-full">
        <!-- Brand -->
        <div class="h-16 flex items-center justify-center border-b border-gray-800">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-1.5 group">
                <div class="flex flex-col justify-center items-center">
                    <span class="text-lg font-black tracking-tight text-white uppercase leading-none mb-0.5 whitespace-nowrap">
                        Nhaxa<span class="text-transparent bg-clip-text bg-gradient-to-r from-teal-400 to-emerald-300">VN</span>
                    </span>
                    <span class="text-[7px] font-bold text-gray-500 tracking-[0.15em] uppercase leading-none whitespace-nowrap">
                        Admin Panel
                    </span>
                </div>
            </a>
        </div>

        <!-- Navigation -->
        <nav class="flex-grow py-6 px-4 space-y-1 overflow-y-auto">

            <a href="{{ route('admin.dashboard') }}" class="sidebar-link flex items-center px-3 py-2 rounded-md {{ request()->routeIs('admin.dashboard') ? 'active text-white bg-white/10' : '' }}">
                <i data-lucide="layout-dashboard" class="w-4 h-4 mr-3"></i>
                <span class="font-medium text-sm">Dashboard</span>
            </a>

            <div class="text-[10px] font-bold uppercase tracking-wider mb-1 mt-5 px-3 text-[#627193]">Nội dung</div>

            <a href="{{ route('admin.media') }}" class="sidebar-link flex items-center px-3 py-2 rounded-md {{ request()->routeIs('admin.media*') ? 'active text-white bg-white/10' : '' }}">
                <i data-lucide="image" class="w-4 h-4 mr-3"></i>
                <span class="font-medium text-sm">Media</span>
            </a>
            <a href="{{ route('admin.blog') }}" class="sidebar-link flex items-center px-3 py-2 rounded-md {{ request()->routeIs('admin.blog*') ? 'active text-white bg-white/10' : '' }}">
                <i data-lucide="file-text" class="w-4 h-4 mr-3"></i>
                <span class="font-medium text-sm">Bài viết</span>
            </a>
            <a href="{{ route('admin.products') }}" class="sidebar-link flex items-center px-3 py-2 rounded-md {{ request()->routeIs('admin.products*') ? 'active text-white bg-white/10' : '' }}">
                <i data-lucide="package" class="w-4 h-4 mr-3"></i>
                <span class="font-medium text-sm">Sản phẩm</span>
            </a>
            <a href="{{ route('admin.artisans') }}" class="sidebar-link flex items-center px-3 py-2 rounded-md {{ request()->routeIs('admin.artisans*') ? 'active text-white bg-white/10' : '' }}">
                <i data-lucide="hand-heart" class="w-4 h-4 mr-3"></i>
                <span class="font-medium text-sm">Nghệ nhân</span>
            </a>
            <a href="{{ route('admin.stores') }}" class="sidebar-link flex items-center px-3 py-2 rounded-md {{ request()->routeIs('admin.stores*') ? 'active text-white bg-white/10' : '' }}">
                <i data-lucide="store" class="w-4 h-4 mr-3"></i>
                <span class="font-medium text-sm">Cơ sở SX</span>
            </a>
            <a href="{{ route('admin.patterns') }}" class="sidebar-link flex items-center px-3 py-2 rounded-md {{ request()->routeIs('admin.patterns*') ? 'active text-white bg-white/10' : '' }}">
                <i data-lucide="palette" class="w-4 h-4 mr-3"></i>
                <span class="font-medium text-sm">Hoa văn lụa</span>
            </a>
            <a href="{{ route('admin.testimonials') }}" class="sidebar-link flex items-center px-3 py-2 rounded-md {{ request()->routeIs('admin.testimonials*') ? 'active text-white bg-white/10' : '' }}">
                <i data-lucide="message-square-quote" class="w-4 h-4 mr-3"></i>
                <span class="font-medium text-sm">Đánh giá</span>
            </a>
            <a href="{{ route('admin.lookbooks') }}" class="sidebar-link flex items-center px-3 py-2 rounded-md {{ request()->routeIs('admin.lookbooks*') ? 'active text-white bg-white/10' : '' }}">
                <i data-lucide="camera" class="w-4 h-4 mr-3"></i>
                <span class="font-medium text-sm">Lookbook</span>
            </a>
            <a href="{{ route('admin.press') }}" class="sidebar-link flex items-center px-3 py-2 rounded-md {{ request()->routeIs('admin.press*') ? 'active text-white bg-white/10' : '' }}">
                <i data-lucide="newspaper" class="w-4 h-4 mr-3"></i>
                <span class="font-medium text-sm">Báo chí</span>
            </a>

            <div class="text-[10px] font-bold uppercase tracking-wider mb-1 mt-5 px-3 text-[#627193]">Trang</div>

            <a href="{{ route('admin.home-page') }}" class="sidebar-link flex items-center px-3 py-2 rounded-md {{ request()->routeIs('admin.home-page*') ? 'active text-white bg-white/10' : '' }}">
                <i data-lucide="star" class="w-4 h-4 mr-3"></i>
                <span class="font-medium text-sm">Hero & Làng nghề</span>
            </a>
            <a href="{{ route('admin.process-page') }}" class="sidebar-link flex items-center px-3 py-2 rounded-md {{ request()->routeIs('admin.process-page*') ? 'active text-white bg-white/10' : '' }}">
                <i data-lucide="factory" class="w-4 h-4 mr-3"></i>
                <span class="font-medium text-sm">Quy trình SX</span>
            </a>
            <a href="{{ route('admin.contact-page') }}" class="sidebar-link flex items-center px-3 py-2 rounded-md {{ request()->routeIs('admin.contact-page*') ? 'active text-white bg-white/10' : '' }}">
                <i data-lucide="phone" class="w-4 h-4 mr-3"></i>
                <span class="font-medium text-sm">Trang liên hệ</span>
            </a>

            <div class="text-[10px] font-bold uppercase tracking-wider mb-1 mt-5 px-3 text-[#627193]">Hệ thống</div>

            <a href="{{ route('admin.appearance') }}" class="sidebar-link flex items-center px-3 py-2 rounded-md {{ request()->routeIs('admin.appearance*') ? 'active text-white bg-white/10' : '' }}">
                <i data-lucide="paintbrush" class="w-4 h-4 mr-3"></i>
                <span class="font-medium text-sm">Giao diện</span>
            </a>
            <a href="{{ route('admin.contacts') }}" class="sidebar-link flex items-center px-3 py-2 rounded-md {{ request()->routeIs('admin.contacts*') ? 'active text-white bg-white/10' : '' }}">
                <i data-lucide="mail" class="w-4 h-4 mr-3"></i>
                <span class="font-medium text-sm">Tin nhắn</span>
                @if(($unreadContacts ?? \App\Models\Contact::unread()->count()) > 0)
                <span class="ml-auto bg-red-500 text-white text-[10px] font-bold px-1.5 py-0.5 rounded-full leading-none">{{ $unreadContacts ?? \App\Models\Contact::unread()->count() }}</span>
                @endif
            </a>
            <a href="{{ route('admin.users') }}" class="sidebar-link flex items-center px-3 py-2 rounded-md {{ request()->routeIs('admin.users*') ? 'active text-white bg-white/10' : '' }}">
                <i data-lucide="users" class="w-4 h-4 mr-3"></i>
                <span class="font-medium text-sm">Người dùng</span>
            </a>
            <a href="{{ route('admin.settings') }}" class="sidebar-link flex items-center px-3 py-2 rounded-md {{ request()->routeIs('admin.settings*') ? 'active text-white bg-white/10' : '' }}">
                <i data-lucide="settings" class="w-4 h-4 mr-3"></i>
                <span class="font-medium text-sm">Cài đặt</span>
            </a>
        </nav>

        <!-- User Profile (Bottom) -->
        <div class="p-4 border-t border-gray-800">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <div class="w-9 h-9 rounded-full bg-teal-700 flex items-center justify-center text-white font-bold text-sm">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div class="ml-3">
                        <div class="text-sm font-medium text-white">{{ Auth::user()->name }}</div>
                        <div class="text-xs text-gray-500">Admin</div>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-gray-400 hover:text-white transition-colors p-1" title="Đăng xuất">
                        <i data-lucide="log-out" class="w-5 h-5"></i>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main Content Wrapper -->
    <div class="flex-grow flex flex-col h-screen overflow-hidden">

        <!-- Navbar -->
        <header class="h-16 bg-white dark:bg-[#212738] border-b border-gray-200 dark:border-gray-700 flex items-center justify-between px-6 z-10">
            <div class="flex items-center w-full max-w-md">
                <button @click="sidebarOpen = !sidebarOpen" class="md:hidden mr-4 text-gray-600 dark:text-gray-300"><i data-lucide="menu" class="w-6 h-6"></i></button>
                <div class="relative w-full hidden md:block">
                    <i data-lucide="search" class="w-4 h-4 text-gray-400 absolute left-3 top-3"></i>
                    <input type="text" placeholder="Tìm kiếm..." class="w-full pl-10 pr-4 py-2 text-sm text-gray-700 dark:text-gray-200 bg-transparent border-none focus:ring-0 placeholder-gray-400 dark:placeholder-gray-500 font-medium">
                </div>
            </div>
            <div class="flex items-center space-x-4">
                <button class="relative p-2 text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-full transition-colors">
                    <i data-lucide="bell" class="w-5 h-5"></i>
                </button>
                <!-- Dark Mode Toggle -->
                <button @click="darkMode = !darkMode; $nextTick(() => lucide.createIcons())" class="p-2 text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-full transition-colors" title="Chuyển chế độ sáng/tối">
                    <i x-show="!darkMode" data-lucide="moon" class="w-5 h-5"></i>
                    <i x-show="darkMode" data-lucide="sun" class="w-5 h-5"></i>
                </button>
            </div>
        </header>

        <!-- Page Content -->
        <main class="flex-grow overflow-y-auto p-6 bg-[#F7F7F7] dark:bg-[#1a1f2e]">
            @if(session('success'))
            <div class="bg-green-50 dark:bg-green-900/30 border border-green-200 dark:border-green-800 text-green-700 dark:text-green-300 px-4 py-3 rounded-lg mb-4 text-sm flex items-center">
                <i data-lucide="check-circle" class="w-4 h-4 mr-2"></i>
                {{ session('success') }}
            </div>
            @endif
            @if(session('error'))
            <div class="bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-300 px-4 py-3 rounded-lg mb-4 text-sm flex items-center">
                <i data-lucide="alert-circle" class="w-4 h-4 mr-2"></i>
                {{ session('error') }}
            </div>
            @endif
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="bg-white dark:bg-[#212738] border-t border-gray-200 dark:border-gray-700 py-4 px-6 text-center md:text-left text-xs text-gray-500 dark:text-gray-400">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <p>Copyright &copy; {{ date('Y') }} <a href="https://nhaxa.vn" class="text-teal-700 dark:text-teal-400 font-medium hover:underline">NhaxaVN</a></p>
                <p class="mt-2 md:mt-0">Handcrafted With <i data-lucide="heart" class="w-3 h-3 text-red-500 inline mx-0.5"></i></p>
            </div>
        </footer>
    </div>
</div>

<script>lucide.createIcons();</script>
</body>
</html>
