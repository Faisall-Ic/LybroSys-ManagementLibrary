<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-3xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-purple-600 to-blue-600">
                    Detail Peminjaman
                </h2>
                <p class="text-gray-600 mt-2">Kelola status peminjaman buku</p>
            </div>
            <a href="{{ route('pesanan.index') }}" 
               class="inline-flex items-center px-4 py-2 text-gray-700 bg-white border border-gray-300 rounded-xl hover:bg-gray-50 transition-all duration-200">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Kembali ke Daftar
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Main Card -->
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                <!-- Header -->
                <div class="px-8 py-6 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-gray-100">
                    <h3 class="text-xl font-semibold text-gray-900">Informasi Peminjaman</h3>
                    <p class="text-gray-600 text-sm mt-1">Detail lengkap peminjaman buku</p>
                </div>

                <div class="p-8">
                    @if (session('success'))
                        <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-xl">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span class="text-green-700 font-medium">{{ session('success') }}</span>
                            </div>
                        </div>
                    @endif

                    <form action="{{ route('pesanan.updateStatus', $pesanan->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                            <!-- Left Column - Book Information -->
                            <div class="space-y-6">
                                <!-- Book Cover -->
                                <div class="bg-gray-50 rounded-2xl p-6 border border-gray-200">
                                    <h4 class="text-lg font-semibold text-gray-900 mb-4">Informasi Buku</h4>
                                    <div class="flex items-center space-x-4">
                                        <div class="flex-shrink-0">
                                            @if($pesanan->produk->gambar)
                                                <img src="{{ asset('storage/' . $pesanan->produk->gambar) }}" 
                                                     alt="{{ $pesanan->produk->nama_buku }}" 
                                                     class="w-20 h-24 object-cover rounded-xl border border-gray-200 shadow-sm">
                                            @else
                                                <div class="w-20 h-24 bg-gradient-to-br from-gray-200 to-gray-300 rounded-xl border border-gray-200 flex items-center justify-center">
                                                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                                    </svg>
                                                </div>
                                            @endif
                                        </div>
                                        <div>
                                            <h5 class="font-bold text-gray-900 text-lg">{{ $pesanan->produk->nama_buku }}</h5>
                                            <p class="text-gray-600 text-sm mt-1">Kategori: {{ $pesanan->produk->kategori ?? 'General' }}</p>
                                            <p class="text-gray-600 text-sm">Stok Tersedia: {{ $pesanan->produk->jumlah }}</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Borrower Information -->
                                <div class="bg-gray-50 rounded-2xl p-6 border border-gray-200">
                                    <h4 class="text-lg font-semibold text-gray-900 mb-4">Informasi Peminjam</h4>
                                    <div class="flex items-center space-x-3">
                                        <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-purple-500 rounded-xl flex items-center justify-center text-white font-bold text-lg">
                                            {{ strtoupper(substr($pesanan->user->name ?? 'U', 0, 1)) }}
                                        </div>
                                        <div>
                                            <p class="font-semibold text-gray-900">{{ $pesanan->user->name ?? '-' }}</p>
                                            <p class="text-gray-600 text-sm">{{ $pesanan->user->email ?? '-' }}</p>
                                            <p class="text-gray-500 text-xs mt-1">Role: {{ $pesanan->user->role ?? 'User' }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Right Column - Order Details -->
                            <div class="space-y-6">
                                <!-- Order Summary -->
                                <div class="bg-gray-50 rounded-2xl p-6 border border-gray-200">
                                    <h4 class="text-lg font-semibold text-gray-900 mb-4">Detail Peminjaman</h4>
                                    <div class="space-y-4">
                                        <div class="flex justify-between items-center">
                                            <span class="text-gray-600">Jumlah Dipinjam</span>
                                            <span class="font-semibold text-gray-900">{{ $pesanan->jumlah }} buku</span>
                                        </div>
                                        <div class="flex justify-between items-center">
                                            <span class="text-gray-600">Tanggal Pinjam</span>
                                            <span class="font-semibold text-gray-900">{{ $pesanan->created_at->format('d M Y') }}</span>
                                        </div>
                                        <div class="flex justify-between items-center">
                                            <span class="text-gray-600">Waktu Pinjam</span>
                                            <span class="font-semibold text-gray-900">{{ $pesanan->created_at->format('H:i') }}</span>
                                        </div>
                                        <div class="flex justify-between items-center">
                                            <span class="text-gray-600">Estimasi Kembali</span>
                                            <span class="font-semibold text-gray-900">{{ $pesanan->created_at->addDays(7)->format('d M Y') }}</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Status Update -->
                                <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-2xl p-6 border border-blue-200">
                                    <h4 class="text-lg font-semibold text-gray-900 mb-4">Update Status</h4>
                                    
                                    <!-- Current Status -->
                                    <div class="flex items-center justify-between mb-4 p-3 bg-white rounded-xl border border-gray-200">
                                        <span class="text-gray-700 font-medium">Status Saat Ini:</span>
                                        <span class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-semibold
                                            {{ $pesanan->status == 'dipinjam' ? 'bg-amber-100 text-amber-800 border border-amber-200' : 
                                               ($pesanan->status == 'dikembalikan' ? 'bg-green-100 text-green-800 border border-green-200' : 
                                               'bg-red-100 text-red-800 border border-red-200') }}">
                                            @if($pesanan->status == 'dipinjam')
                                                ⏳ Sedang Dipinjam
                                            @elseif($pesanan->status == 'dikembalikan')
                                                ✅ Sudah Dikembalikan
                                            @else
                                                ❌ Ditolak
                                            @endif
                                        </span>
                                    </div>

                                    <!-- Status Selector -->
                                    <div class="space-y-3">
                                        <label for="status" class="block text-sm font-semibold text-gray-900">Ubah Status:</label>
                                        <select name="status" id="status" required 
                                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 bg-white">
                                            <option value="dipinjam" {{ old('status', $pesanan->status) == 'dipinjam' ? 'selected' : '' }}>📖 Sedang Dipinjam</option>
                                            <option value="dikembalikan" {{ old('status', $pesanan->status) == 'dikembalikan' ? 'selected' : '' }}>✅ Sudah Dikembalikan</option>
                                            <option value="ditolak" {{ old('status', $pesanan->status) == 'ditolak' ? 'selected' : '' }}>❌ Ditolak</option>
                                        </select>
                                        <p class="text-xs text-gray-500">Pilih status baru untuk peminjaman ini</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex items-center justify-between pt-8 mt-8 border-t border-gray-200">
                            <a href="{{ route('pesanan.index') }}" 
                               class="inline-flex items-center px-6 py-3 text-gray-700 bg-white border border-gray-300 rounded-xl hover:bg-gray-50 transition-all duration-200 font-medium">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                                Batalkan
                            </a>
                            <button type="submit" 
                                    class="inline-flex items-center px-8 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white font-medium rounded-xl hover:shadow-lg hover:shadow-blue-500/25 transition-all duration-200 transform hover:-translate-y-0.5">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>