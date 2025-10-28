<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-3xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-purple-600 to-blue-600">
                    @if(Auth::user()->role === 'siswa')
                    Library Dashboard
                    @else
                    Library Overview
                    @endif
                </h2>
                <p class="text-gray-600 mt-2">
                    @if(Auth::user()->role === 'siswa')
                    Welcome to your digital library
                    @else
                    Welcome to your digital library management system
                    @endif
                </p>
            </div>
            <div class="flex items-center space-x-3">
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input type="text" placeholder="Search books..." class="pl-10 pr-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-transparent w-64">
                </div>
            </div>
        </div>
    </x-slot>

    @if(Auth::user()->role === 'siswa')
    <!-- DASHBOARD SISWA - TAMPILAN BARU -->
    <div class="p-8 space-y-8">
        <!-- Welcome Section -->
        <div class="bg-gradient-to-r from-purple-50 to-blue-50 rounded-2xl p-8 border border-purple-100">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                <div class="mb-6 lg:mb-0">
                    <h1 class="text-4xl font-bold text-gray-900 mb-3">Hello, {{ Auth::user()->name }}! 👋</h1>
                    <p class="text-gray-600 text-lg">Ready to explore amazing books in our library?</p>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="text-center p-4 bg-white rounded-xl border border-gray-200 shadow-sm">
                        <p class="text-2xl font-bold text-purple-600">{{ \App\Models\Peminjaman::where('user_id', Auth::id())->where('status', 'dipinjam')->count() }}</p>
                        <p class="text-sm text-gray-600">Books Borrowed</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Books Grid Section -->
        <div class="space-y-6">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-2xl font-bold text-gray-900">Available Books</h3>
                    <p class="text-gray-600 mt-1">Discover and borrow books from our collection</p>
                </div>
                <div class="flex items-center space-x-4">
                    <select class="border border-gray-300 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        <option>All Categories</option>
                        @foreach($produk->pluck('kategori')->unique() as $category)
                            <option>{{ $category }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Books Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @forelse ($produk as $p)
                <div class="group bg-white rounded-2xl border border-gray-200 overflow-hidden hover:shadow-xl transition-all duration-500 transform hover:-translate-y-2">
                    <!-- Book Cover -->
                    <div class="relative h-48 bg-gradient-to-br from-gray-900 to-gray-700 overflow-hidden">
                        @if($p->gambar)
                            <img class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" 
                                 src="{{ asset('storage/' . $p->gambar) }}" 
                                 alt="{{ $p->nama_buku }}">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/20 to-transparent"></div>
                        @else
                            <div class="w-full h-full flex flex-col items-center justify-center bg-gradient-to-br from-blue-900/80 to-purple-900/80">
                                <svg class="w-16 h-16 text-white/80 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                </svg>
                                <span class="text-white/70 text-sm font-medium">No Cover Image</span>
                            </div>
                        @endif
                        
                        <!-- Category Badge -->
                        <div class="absolute top-4 left-4">
                            <span class="px-3 py-1.5 bg-white/20 backdrop-blur-md text-xs font-semibold text-white rounded-full border border-white/30">
                                📚 {{ $p->kategori ?? 'General' }}
                            </span>
                        </div>
                        
                        <!-- Stock Indicator -->
                        <div class="absolute top-4 right-4">
                            <span class="px-3 py-1.5 text-xs font-semibold rounded-full backdrop-blur-md border
                                {{ $p->jumlah > 10 ? 'bg-green-500/90 text-white border-green-400' : 
                                   ($p->jumlah > 5 ? 'bg-blue-500/90 text-white border-blue-400' : 
                                   ($p->jumlah > 0 ? 'bg-amber-500/90 text-white border-amber-400' : 'bg-red-500/90 text-white border-red-400')) }}">
                                {{ $p->jumlah }} available
                            </span>
                        </div>

                        <!-- Book Title Overlay -->
                        <div class="absolute bottom-4 left-4 right-4">
                            <h4 class="text-lg font-bold text-white leading-tight line-clamp-2 group-hover:text-blue-200 transition-colors">
                                {{ $p->nama_buku }}
                            </h4>
                        </div>
                    </div>

                    <!-- Book Info -->
                    <div class="p-5">
                        <!-- Description -->
                        <div class="mb-4">
                            <p class="text-gray-700 leading-relaxed line-clamp-2 text-sm">
                                {{ $p->deskripsi ?? 'No description available for this book. Explore the details to learn more about this title.' }}
                            </p>
                        </div>

                        <!-- Additional Info -->
                        <div class="flex items-center justify-between text-sm text-gray-500 mb-4">
                            <div class="flex items-center">
                                <svg class="w-4 h-4 mr-1 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span>Added recently</span>
                            </div>
                            <div class="flex items-center">
                                <svg class="w-4 h-4 mr-1 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                <span>Available</span>
                            </div>
                        </div>

                        <!-- Action Button -->
                        <div class="flex space-x-3">
                            <a href="{{ route('produk.show', $p->id) }}" 
                               class="flex-1 inline-flex items-center justify-center px-4 py-3 bg-gradient-to-r from-purple-600 to-blue-600 text-white font-medium rounded-xl hover:shadow-lg hover:shadow-purple-500/25 transition-all duration-300 group/btn">
                                <span>Borrow Book</span>
                                <svg class="w-4 h-4 ml-2 transform group-hover/btn:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                </svg>
                            </a>
                        </div>
                    </div>

                    <!-- Hover Effect Border -->
                    <div class="absolute inset-0 border-2 border-transparent group-hover:border-purple-500/20 rounded-2xl pointer-events-none transition-all duration-500"></div>
                </div>
                @empty
                <!-- Empty State -->
                <div class="col-span-full text-center py-16 bg-gradient-to-br from-gray-50 to-gray-100 rounded-2xl border-2 border-dashed border-gray-300">
                    <div class="w-24 h-24 bg-white rounded-full flex items-center justify-center mx-auto mb-6 shadow-sm">
                        <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">No Books Available</h3>
                    <p class="text-gray-600 max-w-md mx-auto">
                        There are currently no books available in the library. Please check back later.
                    </p>
                </div>
                @endforelse
            </div>
        </div>
    </div>

@else
<!-- DASHBOARD ADMIN - CARD LAYOUT -->
<div class="p-8 space-y-8">
    <!-- Header Stats -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <!-- Total Book Titles -->
        <div class="bg-white rounded-xl p-4 border border-gray-200 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Books</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $produk->count() }}</p>
                </div>
                <div class="p-2 bg-purple-100 rounded-lg">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Total Copies Available -->
        <div class="bg-white rounded-xl p-4 border border-gray-200 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Stocks</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $produk->sum('jumlah') }}</p>
                </div>
                <div class="p-2 bg-blue-100 rounded-lg">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Books Available for Borrowing -->
        <div class="bg-white rounded-xl p-4 border border-gray-200 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Available Books</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $produk->where('jumlah', '>', 0)->count() }}</p>
                </div>
                <div class="p-2 bg-green-100 rounded-lg">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Currently Borrowed Books -->
        <div class="bg-white rounded-xl p-4 border border-gray-200 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Borrowed Books</p>
                    <p class="text-2xl font-bold text-gray-900">{{ \App\Models\Peminjaman::where('status', 'dipinjam')->count() }}</p>
                </div>
                <div class="p-2 bg-amber-100 rounded-lg">
                    <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 p-6 bg-white rounded-xl border border-gray-200 shadow-sm">
        <div class="flex items-center space-x-4">
            <select class="border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                <option>All Categories</option>
                @foreach($produk->pluck('kategori')->unique() as $category)
                    <option>{{ $category }}</option>
                @endforeach
            </select>
            <select class="border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                <option>All Status</option>
                <option>In Stock</option>
                <option>Low Stock</option>
                <option>Out of Stock</option>
            </select>
        </div>
        
        <a href="{{ route('produk.create') }}" 
           class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-purple-600 to-blue-600 text-white font-medium rounded-lg hover:shadow-lg hover:shadow-purple-500/25 transition-all duration-300">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Add New Book
        </a>
    </div>

    <!-- Books Grid Section -->
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-2xl font-bold text-gray-900">Library Collection</h3>
                <p class="text-gray-600 mt-1">Manage all books in your library</p>
            </div>
            <a href="{{ route('produk.index') }}" class="text-sm text-purple-600 hover:text-purple-800 font-medium">
                View All Books →
            </a>
        </div>

        <!-- Books Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @forelse ($produk->take(8) as $p)
            <div class="group bg-white rounded-2xl border border-gray-200 overflow-hidden hover:shadow-xl transition-all duration-500 transform hover:-translate-y-2">
                <!-- Book Cover -->
                <div class="relative h-48 bg-gradient-to-br from-gray-900 to-gray-700 overflow-hidden">
                    @if($p->gambar)
                        <img class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" 
                             src="{{ asset('storage/' . $p->gambar) }}" 
                             alt="{{ $p->nama_buku }}">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/20 to-transparent"></div>
                    @else
                        <div class="w-full h-full flex flex-col items-center justify-center bg-gradient-to-br from-blue-900/80 to-purple-900/80">
                            <svg class="w-16 h-16 text-white/80 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                            <span class="text-white/70 text-sm font-medium">No Cover Image</span>
                        </div>
                    @endif
                    
                    <!-- Category Badge -->
                    <div class="absolute top-4 left-4">
                        <span class="px-3 py-1.5 bg-white/20 backdrop-blur-md text-xs font-semibold text-white rounded-full border border-white/30">
                            📚 {{ $p->kategori ?? 'General' }}
                        </span>
                    </div>
                    
                    <!-- Stock Indicator -->
                    <div class="absolute top-4 right-4">
                        <span class="px-3 py-1.5 text-xs font-semibold rounded-full backdrop-blur-md border
                            {{ $p->jumlah > 10 ? 'bg-green-500/90 text-white border-green-400' : 
                               ($p->jumlah > 5 ? 'bg-blue-500/90 text-white border-blue-400' : 
                               ($p->jumlah > 0 ? 'bg-amber-500/90 text-white border-amber-400' : 'bg-red-500/90 text-white border-red-400')) }}">
                            {{ $p->jumlah }} available
                        </span>
                    </div>

                    <!-- Book Title Overlay -->
                    <div class="absolute bottom-4 left-4 right-4">
                        <h4 class="text-lg font-bold text-white leading-tight line-clamp-2 group-hover:text-blue-200 transition-colors">
                            {{ $p->nama_buku }}
                        </h4>
                    </div>
                </div>

                <!-- Book Info -->
                <div class="p-5">
                    <!-- Description -->
                    <div class="mb-4">
                        <p class="text-gray-700 leading-relaxed line-clamp-2 text-sm">
                            {{ $p->deskripsi ?? 'No description available for this book.' }}
                        </p>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex space-x-2">
                        <a href="{{ route('produk.edit', $p->id) }}" 
                           class="flex-1 inline-flex items-center justify-center px-3 py-2 bg-gradient-to-r from-purple-600 to-blue-600 text-white text-sm font-medium rounded-xl hover:shadow-lg hover:shadow-purple-500/25 transition-all duration-300">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                            Edit
                        </a>
                        <form action="{{ route('produk.destroy', $p->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    onclick="return confirm('Are you sure you want to delete this book?')"
                                    class="inline-flex items-center px-3 py-2 bg-red-600 text-white text-sm font-medium rounded-xl hover:bg-red-700 transition-colors duration-200">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Hover Effect Border -->
                <div class="absolute inset-0 border-2 border-transparent group-hover:border-purple-500/20 rounded-2xl pointer-events-none transition-all duration-500"></div>
            </div>
            @empty
            <!-- Empty State -->
            <div class="col-span-full text-center py-16 bg-gradient-to-br from-gray-50 to-gray-100 rounded-2xl border-2 border-dashed border-gray-300">
                <div class="w-24 h-24 bg-white rounded-full flex items-center justify-center mx-auto mb-6 shadow-sm">
                    <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">No Books Available</h3>
                <p class="text-gray-600 max-w-md mx-auto mb-6">
                    Get started by adding your first book to the library.
                </p>
                <a href="{{ route('produk.create') }}" 
                   class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-purple-600 to-blue-600 text-white font-medium rounded-xl hover:shadow-lg hover:shadow-purple-500/25 transition-all duration-300">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Add First Book
                </a>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endif
</x-app-layout>