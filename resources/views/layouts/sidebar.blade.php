<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LYBROSYS - Library System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        .sidebar {
            background: linear-gradient(180deg, #1e40af 0%, #3730a3 100%);
            width: 280px; /* Fixed width yang reasonable */
        }
        .nav-item {
            transition: all 0.2s ease;
            border-left: 3px solid transparent;
        }
        .nav-item:hover {
            background: rgba(255, 255, 255, 0.1);
            border-left-color: #60a5fa;
        }
        .nav-item.active {
            background: rgba(255, 255, 255, 0.15);
            border-left-color: #3b82f6;
        }
    </style>
</head>
<body class="bg-gray-50 ">
    <div class="flex h-screen z-50">
        <!-- Sidebar -->
        <div class="sidebar text-white flex flex-col flex-shrink-0">
            
            <!-- Header -->
            <div class="p-4 border-b border-blue-400/30">
                <div class="flex items-center space-x-3">
                    <div class="bg-white px-1 rounded-md">
                        <img src="/storage/img/logo.png" class="w-16" alt="">
                    </div>
                    <div>
                        <h1 class="text-lg font-bold">LYBROSYS</h1>
                        <p class="text-blue-200 text-xs">Library System</p>
                    </div>
                </div>
            </div>

            <!-- User Info -->
            <div class="p-4 border-b border-blue-400/30">
                <div class="flex items-center space-x-3">
                    <div class="w-8 h-8 bg-blue-400 rounded-full flex items-center justify-center">
                        <span class="text-white text-sm font-bold">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </span>
                    </div>
                    <div class="flex-1">
                        <p class="font-medium text-sm">{{ Auth::user()->name }}</p>
                        <p class="text-blue-200 text-xs capitalize">{{ Auth::user()->role }}</p>
                    </div>
                </div>
            </div>

            <!-- Navigation Menu -->
            <nav class="flex-1 p-4 space-y-1">
                <!-- Dashboard -->
                <a href="{{ route('dashboard') }}" 
                   class="nav-item flex items-center space-x-3 p-3 rounded-lg {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="fas fa-chart-line w-5 text-blue-300"></i>
                    <span>Dashboard</span>
                </a>

                <!-- Books Management (Admin) -->
                @if(Auth::check() && Auth::user()->role === 'admin')
                <a href="{{ route('produk.index') }}" 
                   class="nav-item flex items-center space-x-3 p-3 rounded-lg {{ request()->routeIs('produk.*') ? 'active' : '' }}">
                    <i class="fas fa-book w-5 text-green-300"></i>
                    <span>Books</span>
                </a>

                <!-- Borrow Requests -->
                <a href="{{ route('pesanan.index') }}" 
                   class="nav-item flex items-center space-x-3 p-3 rounded-lg {{ request()->routeIs('pesanan.*') ? 'active' : '' }}">
                    <i class="fas fa-handshake w-5 text-yellow-300"></i>
                    <span>Borrow List</span>
                </a>
                @endif

                <!-- History (Student) -->
                @if(Auth::check() && Auth::user()->role === 'siswa')
                <a href="{{ route('riwayat') }}" 
                   class="nav-item flex items-center space-x-3 p-3 rounded-lg {{ request()->routeIs('riwayat') ? 'active' : '' }}">
                    <i class="fas fa-history w-5 text-purple-300"></i>
                    <span>History</span>
                </a>
                @endif

                <!-- Settings -->
                <a href="{{ route('profile.edit') }}" 
                   class="nav-item flex items-center space-x-3 p-3 rounded-lg {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                    <i class="fas fa-user w-5 text-gray-300"></i>
                    <span>Profile</span>
                </a>
            </nav>

            <!-- Logout -->
            <div class="p-4 border-t border-blue-400/30">
                <a href="{{ route('logout') }}" 
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                   class="flex items-center space-x-3 p-3 rounded-lg text-red-300 hover:bg-red-500/20 transition-colors">
                    <i class="fas fa-sign-out-alt w-5"></i>
                    <span>Logout</span>
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                    @csrf
                </form>
            </div>
        </div>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Top Bar -->
            <header class="bg-white border-b border-gray-200 sticky top-0 z-10">
                <div class="flex items-center justify-between h-16 ps-6">
                    <div class="flex items-center space-x-4">
                        <h2 class="text-xl font-bold text-gray-800">Dashboard</h2>
                    </div>
                    <div class="flex items-center space-x-4">
                        <div class="text-right">
                            <p class="text-sm font-medium text-gray-800">{{ Auth::user()->name }}</p>
                            <p class="text-xs text-gray-500 capitalize">{{ Auth::user()->role }}</p>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Main Content -->
            <main class="flex-1 overflow-y-auto bg-gray-50 p-6">
                <div class="max-w-full">
                    <!-- Your existing dashboard content goes here -->
                    @yield('content')
                    
                </div>
            </main>
        </div>
    </div>
</body>
</html>