<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistem Pembayaran Sekolah')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <aside class="fixed inset-y-0 left-0 z-50 w-64 text-white transform transition-transform duration-300 ease-in-out lg:translate-x-0 -translate-x-full shadow-lg" id="sidebar" style="background: linear-gradient(180deg, #224abe 10%, #1e40af 100%);">
            <div class="flex flex-col h-full">
                <!-- Logo -->
                <div class="flex items-center justify-between h-16 px-4 border-b" style="border-color: rgba(255,255,255,0.1);">
                    <div class="flex items-center">
                        <img src="/images/logo.png" alt="Logo" class="h-15 w-10 mr-3">
                        {{-- <i class="fas fa-smile text-white text-2xl mr-2"></i> --}}
                        <h1 class="text-lg font-bold text-white">MA GALUNGGUNG</h1>
                    </div>
                    <button id="sidebar-close" class="lg:hidden text-white hover:text-blue-200">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <!-- Navigation -->
                <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-3 text-white rounded-lg transition-colors {{ request()->routeIs('admin.dashboard') ? 'shadow-sm' : 'hover:opacity-80' }}" style="{{ request()->routeIs('admin.dashboard') ? 'background-color: rgba(255,255,255,0.1);' : '' }}">
                            <i class="fas fa-tachometer-alt w-5 mr-3"></i>
                            Dashboard
                        </a>
                        
                        <div class="pt-4 mt-4 border-t" style="border-color: rgba(255,255,255,0.1);">
                            <div class="px-4 py-2 text-xs font-semibold uppercase tracking-wider" style="color: rgba(255,255,255,0.6);">DATA MASTER</div>
                            <a href="{{ route('admin.students.index') }}" class="flex items-center px-4 py-3 text-white rounded-lg transition-colors {{ request()->routeIs('admin.students.*') ? 'shadow-sm' : 'hover:opacity-80' }}" style="{{ request()->routeIs('admin.students.*') ? 'background-color: rgba(255,255,255,0.1);' : '' }}">
                                <i class="fas fa-users w-5 mr-3"></i>
                                Data Siswa
                            </a>
                            <a href="{{ route('admin.classes.index') }}" class="flex items-center px-4 py-3 text-white rounded-lg transition-colors {{ request()->routeIs('admin.classes.*') ? 'shadow-sm' : 'hover:opacity-80' }}" style="{{ request()->routeIs('admin.classes.*') ? 'background-color: rgba(255,255,255,0.1);' : '' }}">
                                <i class="fas fa-building w-5 mr-3"></i>
                                Data Kelas
                            </a>
                            <a href="{{ route('admin.academic-years.index') }}" class="flex items-center px-4 py-3 text-white rounded-lg transition-colors {{ request()->routeIs('admin.academic-years.*') ? 'shadow-sm' : 'hover:opacity-80' }}" style="{{ request()->routeIs('admin.academic-years.*') ? 'background-color: rgba(255,255,255,0.1);' : '' }}">
                                <i class="fas fa-calendar w-5 mr-3"></i>
                                Tahun Ajaran
                            </a>
                            <a href="{{ route('admin.payment-types.index') }}" class="flex items-center px-4 py-3 text-white rounded-lg transition-colors {{ request()->routeIs('admin.payment-types.*') ? 'shadow-sm' : 'hover:opacity-80' }}" style="{{ request()->routeIs('admin.payment-types.*') ? 'background-color: rgba(255,255,255,0.1);' : '' }}">
                                <i class="fas fa-file-invoice-dollar w-5 mr-3"></i>
                                Jenis Pembayaran
                            </a>
                        </div>

                        <div class="pt-4 mt-4 border-t" style="border-color: rgba(255,255,255,0.1);">
                            <div class="px-4 py-2 text-xs font-semibold uppercase tracking-wider" style="color: rgba(255,255,255,0.6);">TRANSAKSI</div>
                            <a href="{{ route('admin.transactions.index') }}" class="flex items-center px-4 py-3 text-white rounded-lg transition-colors {{ request()->routeIs('admin.transactions.*') ? 'shadow-sm' : 'hover:opacity-80' }}" style="{{ request()->routeIs('admin.transactions.*') ? 'background-color: rgba(255,255,255,0.1);' : '' }}">
                                <i class="fas fa-money-bill-wave w-5 mr-3"></i>
                                Transaksi
                            </a>
                            <a href="{{ route('reports.index') }}" class="flex items-center px-4 py-3 text-white rounded-lg transition-colors {{ request()->routeIs('reports.*') ? 'shadow-sm' : 'hover:opacity-80' }}" style="{{ request()->routeIs('reports.*') ? 'background-color: rgba(255,255,255,0.1);' : '' }}">
                                <i class="fas fa-chart-bar w-5 mr-3"></i>
                                Laporan
                            </a>
                        </div>
                    @elseif(auth()->user()->isPimpinan())
                        <a href="{{ route('pimpinan.dashboard') }}" class="flex items-center px-4 py-3 text-white rounded-lg transition-colors {{ request()->routeIs('pimpinan.dashboard') ? 'shadow-sm' : 'hover:opacity-80' }}" style="{{ request()->routeIs('pimpinan.dashboard') ? 'background-color: rgba(255,255,255,0.1);' : '' }}">
                            <i class="fas fa-tachometer-alt w-5 mr-3"></i>
                            Dashboard
                        </a>
                        <a href="{{ route('reports.index') }}" class="flex items-center px-4 py-3 text-white rounded-lg transition-colors {{ request()->routeIs('reports.*') ? 'shadow-sm' : 'hover:opacity-80' }}" style="{{ request()->routeIs('reports.*') ? 'background-color: rgba(255,255,255,0.1);' : '' }}">
                            <i class="fas fa-chart-bar w-5 mr-3"></i>
                            Laporan
                        </a>
                    @elseif(auth()->user()->isSiswa())
                        <a href="{{ route('siswa.dashboard') }}" class="flex items-center px-4 py-3 text-white rounded-lg transition-colors {{ request()->routeIs('siswa.dashboard') ? 'shadow-sm' : 'hover:opacity-80' }}" style="{{ request()->routeIs('siswa.dashboard') ? 'background-color: rgba(255,255,255,0.1);' : '' }}">
                            <i class="fas fa-tachometer-alt w-5 mr-3"></i>
                            Dashboard
                        </a>
                        <a href="{{ route('siswa.payments') }}" class="flex items-center px-4 py-3 text-white rounded-lg transition-colors {{ request()->routeIs('siswa.payments') ? 'shadow-sm' : 'hover:opacity-80' }}" style="{{ request()->routeIs('siswa.payments') ? 'background-color: rgba(255,255,255,0.1);' : '' }}">
                            <i class="fas fa-history w-5 mr-3"></i>
                            Riwayat Pembayaran
                        </a>
                    @endif
                </nav>

                <!-- User Info & Logout -->
                <div class="p-4 border-t" style="border-color: rgba(255,255,255,0.1);">
                    {{-- <div class="mb-3 px-4">
                        <p class="text-sm font-medium text-white">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-blue-200 capitalize">{{ auth()->user()->role }}</p>
                    </div> --}}
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full flex items-center justify-center px-4 py-3 text-white hover:opacity-80 rounded-lg transition-colors" style="background-color: rgba(255,255,255,0.1);">
                            <i class="fas fa-sign-out-alt mr-2"></i>
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 lg:ml-64">
            <!-- Top Header Bar -->
            <header class="bg-white shadow-sm sticky top-0 z-40">
                <div class="flex items-center justify-between h-16 px-6">
                    <div class="flex items-center">
                        <button id="sidebar-toggle" class="lg:hidden text-gray-500 hover:text-gray-700 mr-4">
                            <i class="fas fa-bars text-xl"></i>
                        </button>
                        <div class="flex items-center">
                            <img src="/images/logo_ma.jpeg" alt="Logo" class="h-10 w-10 mr-3">
                            {{--<i class="fas fa-smile text-blue-600 text-xl mr-2"></i>--}}
                            <span class="text-lg font-semibold text-gray-800">Madrasah Aliyah Galunggung</span>
                        </div>
                    </div>

                    <!-- Search Bar -->
                    <div class="hidden md:flex flex-1 max-w-md mx-8">
                        <div class="relative w-full">
                            <input type="text" placeholder="Search for..." 
                                class="w-full px-4 py-2 pl-10 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                            <button class="absolute right-2 top-1 px-3 py-1 bg-blue-600 text-white text-xs rounded hover:bg-blue-700">Q</button>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="p-6">
                @if(session('success'))
                    <div class="mb-4 p-4 bg-green-50 border-l-4 border-green-500 text-green-800 rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle mr-2"></i>
                            {{ session('success') }}
                        </div>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-4 p-4 bg-red-50 border-l-4 border-red-500 text-red-800 rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            {{ session('error') }}
                        </div>
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-4 p-4 bg-red-50 border-l-4 border-red-500 text-red-800 rounded-lg">
                        <div class="flex items-center mb-2">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            <strong>Terjadi kesalahan:</strong>
                        </div>
                        <ul class="list-disc list-inside ml-6">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <!-- Sidebar Toggle Script -->
    <script>
        const sidebar = document.getElementById('sidebar');
        const sidebarToggle = document.getElementById('sidebar-toggle');
        const sidebarClose = document.getElementById('sidebar-close');

        sidebarToggle?.addEventListener('click', () => {
            sidebar.classList.remove('-translate-x-full');
        });

        sidebarClose?.addEventListener('click', () => {
            sidebar.classList.add('-translate-x-full');
        });

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', (e) => {
            if (window.innerWidth < 1024 && !sidebar.contains(e.target) && !sidebarToggle.contains(e.target)) {
                sidebar.classList.add('-translate-x-full');
            }
        });
    </script>
</body>
</html>
