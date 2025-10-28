<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-3xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-purple-600 to-blue-600">
                    Book Details
                </h2>
                <p class="text-gray-600 mt-2">Explore and manage this book</p>
            </div>
            <a href="{{ route('produk.index') }}" 
               class="inline-flex items-center px-4 py-2 text-gray-700 bg-white border border-gray-300 rounded-xl hover:bg-gray-50 transition-all duration-200">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Back to Library
            </a>
        </div>
    </x-slot>

    <div class="p-8">
        <div class="max-w-6xl mx-auto">
            <!-- Book Overview -->
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden mb-8">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 p-8">
                    <!-- Book Cover Section -->
                    <div class="lg:col-span-1">
                        <div class="relative group">
                            @if($produk->gambar)
                                <img class="w-full h-auto rounded-2xl border border-gray-200 shadow-lg group-hover:shadow-2xl transition-all duration-500"
                                     src="{{ asset('storage/' . $produk->gambar) }}"
                                     alt="{{ $produk->nama_buku }}">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/10 to-transparent rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                            @else
                                <div class="w-full h-80 flex flex-col items-center justify-center bg-gradient-to-br from-gray-100 to-gray-200 rounded-2xl border-2 border-dashed border-gray-300">
                                    <svg class="w-20 h-20 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                    </svg>
                                    <p class="text-gray-500 font-medium">No Cover Image</p>
                                    <p class="text-gray-400 text-sm mt-1">Book cover not available</p>
                                </div>
                            @endif
                            
                            <!-- Quick Actions -->
                            <div class="absolute top-4 right-4 flex space-x-2">
                                <button class="p-2 bg-white/90 backdrop-blur-sm rounded-xl shadow-sm hover:shadow-md transition-all duration-200">
                                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                    </svg>
                                </button>
                                <button class="p-2 bg-white/90 backdrop-blur-sm rounded-xl shadow-sm hover:shadow-md transition-all duration-200">
                                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Book Details Section -->
                    <div class="lg:col-span-2">
                        <div class="space-y-6">
                            <!-- Title & Category -->
                            <div>
                                <h1 class="text-4xl font-bold text-gray-900 mb-3">{{ $produk->nama_buku }}</h1>
                                <div class="flex items-center space-x-4">
                                    <span class="inline-flex items-center px-4 py-2 bg-purple-100 text-purple-800 text-sm font-semibold rounded-full">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                        </svg>
                                        {{ $produk->kategori }}
                                    </span>
                                    <span class="inline-flex items-center px-4 py-2 text-sm font-medium rounded-full
                                        {{ $produk->jumlah > 10 ? 'bg-green-100 text-green-800' : 
                                           ($produk->jumlah > 5 ? 'bg-blue-100 text-blue-800' : 
                                           ($produk->jumlah > 0 ? 'bg-amber-100 text-amber-800' : 'bg-red-100 text-red-800')) }}">
                                        {{ $produk->jumlah }} books available
                                    </span>
                                </div>
                            </div>

                            <!-- Description -->
                            <div class="bg-gray-50 rounded-2xl p-6 border border-gray-200">
                                <h3 class="text-lg font-semibold text-gray-900 mb-3 flex items-center">
                                    <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    About This Book
                                </h3>
                                <p class="text-gray-700 leading-relaxed text-lg">{{ $produk->deskripsi }}</p>
                            </div>

                            <!-- Quick Stats -->
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                                <div class="text-center p-4 bg-blue-50 rounded-xl border border-blue-200">
                                    <div class="text-2xl font-bold text-blue-600">{{ $produk->jumlah }}</div>
                                    <div class="text-sm text-blue-700 font-medium">In Stock</div>
                                </div>
                                <div class="text-center p-4 bg-green-50 rounded-xl border border-green-200">
                                    <div class="text-2xl font-bold text-green-600">24</div>
                                    <div class="text-sm text-green-700 font-medium">Total Reads</div>
                                </div>
                                <div class="text-center p-4 bg-amber-50 rounded-xl border border-amber-200">
                                    <div class="text-2xl font-bold text-amber-600">4.8</div>
                                    <div class="text-sm text-amber-700 font-medium">Rating</div>
                                </div>
                                <div class="text-center p-4 bg-purple-50 rounded-xl border border-purple-200">
                                    <div class="text-2xl font-bold text-purple-600">5</div>
                                    <div class="text-sm text-purple-700 font-medium">Reviews</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Borrow Section -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Borrow Form -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-8">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-2xl font-bold text-gray-900">Borrow This Book</h3>
                            <div class="flex items-center text-sm text-gray-600">
                                <svg class="w-5 h-5 mr-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Available for borrowing
                            </div>
                        </div>

                        @if($produk->jumlah > 0)
                        <form action="{{ route('produk.pinjam', $produk->id) }}" method="POST" class="space-y-6">
                            @csrf

                            <!-- Quantity Selector -->
                            <div class="space-y-3">
                                <label for="jumlah_pinjam" class="block text-sm font-semibold text-gray-900">How many books would you like to borrow?</label>
                                <div class="flex items-center space-x-4">
                                    <div class="relative flex-1">
                                        <input type="number" name="jumlah_pinjam" id="jumlah_pinjam"
                                            min="1" max="{{ $produk->jumlah }}"
                                            value="1"
                                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 text-lg font-semibold">
                                    </div>
                                    <div class="text-sm text-gray-600">
                                        Max: <span class="font-semibold text-blue-600">{{ $produk->jumlah }} books</span>
                                    </div>
                                </div>
                            </div>

                            <button type="submit"
                                class="w-full py-4 bg-gradient-to-r from-blue-600 to-purple-600 text-white font-bold rounded-xl hover:shadow-lg hover:shadow-blue-500/25 transition-all duration-300 transform hover:-translate-y-0.5">
                                <div class="flex items-center justify-center">
                                    <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                    </svg>
                                    Borrow Now
                                </div>
                            </button>
                        </form>
                        @else
                        <!-- Out of Stock State -->
                        <div class="text-center py-12">
                            <div class="w-20 h-20 bg-red-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                                <svg class="w-10 h-10 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 mb-2">Currently Unavailable</h3>
                            <p class="text-gray-600 mb-6">This book is out of stock. Please check back later or explore similar titles.</p>
                            <a href="{{ route('produk.index') }}" 
                               class="inline-flex items-center px-6 py-3 bg-blue-600 text-white font-medium rounded-xl hover:bg-blue-700 transition-colors duration-200">
                                Browse Available Books
                            </a>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Sidebar Info -->
                <div class="lg:col-span-1">
                    <div class="bg-gradient-to-br from-gray-50 to-gray-100 rounded-2xl border border-gray-200 p-6 sticky top-8">
                        <h4 class="text-lg font-semibold text-gray-900 mb-4">Borrowing Information</h4>
                        
                        <div class="space-y-6">
                            <div class="flex items-start space-x-3">
                                <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">7-Day Loan Period</p>
                                    <p class="text-xs text-gray-600">Standard borrowing duration</p>
                                </div>
                            </div>

                            <div class="flex items-start space-x-3">
                                <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">Auto-Renewal Available</p>
                                    <p class="text-xs text-gray-600">If no one is waiting</p>
                                </div>
                            </div>

                            <div class="flex items-start space-x-3">
                                <div class="w-8 h-8 bg-amber-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">Late Fees Apply</p>
                                    <p class="text-xs text-gray-600">$0.50 per day after due date</p>
                                </div>
                            </div>
                        </div>

                        <!-- Messages -->
                        @if (session('error'))
                            <div class="mt-6 p-4 bg-red-50 border border-red-200 rounded-xl">
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 text-red-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span class="text-red-700 text-sm font-medium">{{ session('error') }}</span>
                                </div>
                            </div>
                        @endif

                        @if (session('success'))
                            <div class="mt-6 p-4 bg-green-50 border border-green-200 rounded-xl">
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span class="text-green-700 text-sm font-medium">{{ session('success') }}</span>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>