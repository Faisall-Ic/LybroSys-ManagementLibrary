<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-3xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-purple-600 to-blue-600">
                    Add New Book
                </h2>
                <p class="text-gray-600 mt-2">Expand your library collection</p>
            </div>
            <a href="{{ route('produk.index') }}" 
               class="inline-flex items-center px-4 py-2 text-gray-700 bg-white border border-gray-300 rounded-xl hover:bg-gray-50 transition-all duration-200">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Back to Books List
            </a>
        </div>
    </x-slot>

    <div class="p-8">
        <div class="max-w-4xl mx-auto">

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Main Form -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                        <div class="px-8 py-6 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-gray-100">
                            <h3 class="text-xl font-semibold text-gray-900">Book Information</h3>
                            <p class="text-gray-600 text-sm mt-1">Fill in the details about your new book</p>
                        </div>

                        <form action="{{ route('produk.store') }}" method="POST" enctype="multipart/form-data" class="p-8 space-y-8">
                            @csrf

                            <!-- Book Title -->
                            <div class="space-y-4">
                                <div class="flex items-center space-x-2">
                                    <div class="w-2 h-2 bg-blue-600 rounded-full"></div>
                                    <label for="nama_buku" class="block text-sm font-semibold text-gray-900">Book Title</label>
                                </div>
                                <input name="nama_buku" type="text" id="nama_buku"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 placeholder-gray-400"
                                    placeholder="Enter the complete book title"
                                    value="{{ old('nama_buku') }}" required>
                                @error('nama_buku')
                                    <div class="flex items-center space-x-2 text-red-600 text-sm mt-2">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        <span>{{ $message }}</span>
                                    </div>
                                @enderror
                            </div>

                            <!-- Category & Stock -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Category -->
                                <div class="space-y-4">
                                    <div class="flex items-center space-x-2">
                                        <div class="w-2 h-2 bg-purple-600 rounded-full"></div>
                                        <label for="kategori" class="block text-sm font-semibold text-gray-900">Category</label>
                                    </div>
                                    <div class="relative">
                                        <input name="kategori" type="text" id="kategori"
                                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200 placeholder-gray-400"
                                            placeholder="e.g., Fiction, Science"
                                            value="{{ old('kategori') }}" required>
                                        <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                            </svg>
                                        </div>
                                    </div>
                                    @error('kategori')
                                        <div class="flex items-center space-x-2 text-red-600 text-sm mt-2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                            <span>{{ $message }}</span>
                                        </div>
                                    @enderror
                                </div>

                                <!-- Stock Quantity -->
                                <div class="space-y-4">
                                    <div class="flex items-center space-x-2">
                                        <div class="w-2 h-2 bg-green-600 rounded-full"></div>
                                        <label for="jumlah" class="block text-sm font-semibold text-gray-900">Stock Quantity</label>
                                    </div>
                                    <div class="relative">
                                        <input name="jumlah" type="number" id="jumlah"
                                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200 placeholder-gray-400"
                                            placeholder="Available copies"
                                            value="{{ old('jumlah') }}" required min="0">
                                        <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                        </div>
                                    </div>
                                    @error('jumlah')
                                        <div class="flex items-center space-x-2 text-red-600 text-sm mt-2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                            <span>{{ $message }}</span>
                                        </div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Book Cover Image -->
                            <div class="space-y-4">
                                <div class="flex items-center space-x-2">
                                    <div class="w-2 h-2 bg-amber-600 rounded-full"></div>
                                    <label for="gambar" class="block text-sm font-semibold text-gray-900">Book Cover Image</label>
                                </div>
                                <div class="border-2 border-dashed border-gray-300 rounded-2xl p-6 text-center hover:border-blue-400 transition-all duration-200 bg-gray-50/50">
                                    <div class="max-w-xs mx-auto">
                                        <svg class="w-12 h-12 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        <div class="flex text-sm text-gray-600">
                                            <label for="gambar" class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none">
                                                <span>Upload a cover image</span>
                                                <input name="gambar" type="file" id="gambar" class="sr-only" accept="image/*">
                                            </label>
                                            <p class="pl-1">or drag and drop</p>
                                        </div>
                                        <p class="text-xs text-gray-500 mt-2">PNG, JPG, GIF up to 2MB</p>
                                    </div>
                                </div>
                                @error('gambar')
                                    <div class="flex items-center space-x-2 text-red-600 text-sm mt-2">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        <span>{{ $message }}</span>
                                    </div>
                                @enderror
                            </div>

                            <!-- Description -->
                            <div class="space-y-4">
                                <div class="flex items-center space-x-2">
                                    <div class="w-2 h-2 bg-indigo-600 rounded-full"></div>
                                    <label for="deskripsi" class="block text-sm font-semibold text-gray-900">Book Description</label>
                                </div>
                                <div class="relative">
                                    <textarea name="deskripsi" id="deskripsi"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200 placeholder-gray-400 resize-none"
                                        placeholder="Describe the book content, author, and key features..."
                                        rows="5" required>{{ old('deskripsi') }}</textarea>
                                    <div class="absolute bottom-3 right-3 flex items-center space-x-2">
                                        <span class="text-xs text-gray-400">Min. 50 characters</span>
                                    </div>
                                </div>
                                @error('deskripsi')
                                    <div class="flex items-center space-x-2 text-red-600 text-sm mt-2">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        <span>{{ $message }}</span>
                                    </div>
                                @enderror
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex items-center justify-between pt-8 border-t border-gray-200">
                                <a href="{{ route('produk.index') }}"
                                   class="inline-flex items-center px-6 py-3 text-gray-700 bg-white border border-gray-300 rounded-xl hover:bg-gray-50 transition-all duration-200 font-medium">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                    Cancel
                                </a>
                                <button type="submit"
                                    class="inline-flex items-center px-8 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white font-medium rounded-xl hover:shadow-lg hover:shadow-blue-500/25 transition-all duration-200 transform hover:-translate-y-0.5">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    Add to Library
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Sidebar Help -->
                <div class="lg:col-span-1">
                    <div class="bg-gradient-to-br from-blue-50 to-indigo-100 rounded-2xl border border-blue-200 p-6 sticky top-8">
                        <div class="text-center mb-6">
                            <div class="w-16 h-16 bg-blue-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                                <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                </svg>
                            </div>
                            <h3 class="text-lg font-semibold text-gray-900">Adding a New Book</h3>
                            <p class="text-gray-600 text-sm mt-1">Fill in all required details</p>
                        </div>

                        <div class="space-y-4">
                            <div class="flex items-start space-x-3">
                                <div class="w-6 h-6 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-xs font-semibold mt-0.5">
                                    💡
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">Clear Book Title</p>
                                    <p class="text-xs text-gray-600">Use the complete and official title</p>
                                </div>
                            </div>

                            <div class="flex items-start space-x-3">
                                <div class="w-6 h-6 bg-green-100 text-green-600 rounded-full flex items-center justify-center text-xs font-semibold mt-0.5">
                                    📚
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">Accurate Category</p>
                                    <p class="text-xs text-gray-600">Helps in organization and search</p>
                                </div>
                            </div>

                            <div class="flex items-start space-x-3">
                                <div class="w-6 h-6 bg-purple-100 text-purple-600 rounded-full flex items-center justify-center text-xs font-semibold mt-0.5">
                                    🖼️
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">Quality Cover Image</p>
                                    <p class="text-xs text-gray-600">High-resolution, clear book cover</p>
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 p-4 bg-white rounded-xl border border-blue-200">
                            <p class="text-sm text-gray-600 text-center">
                                <span class="font-semibold text-blue-600">Pro tip:</span> Add ISBN if available for better cataloging
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>