<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-3xl text-gray-900">
                📋 Detail Peminjaman
            </h2>
            <a href="{{ route('peminjamans.index') }}" class="text-gray-600 hover:text-gray-900">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-lg rounded-xl">
                <!-- Header -->
                <div class="bg-gradient-to-r from-green-600 to-green-700 px-8 py-6">
                    <div class="flex items-center gap-4">
                        <div class="w-16 h-16 bg-white rounded-lg flex items-center justify-center">
                            <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold text-white">Peminjaman #{{ $peminjaman->id }}</h3>
                            <p class="text-green-100 text-sm">Status: 
                                @if($peminjaman->status == 'dipinjam')
                                    <span class="font-semibold">📚 Dipinjam</span>
                                @elseif($peminjaman->status == 'dikembalikan')
                                    <span class="font-semibold">✅ Dikembalikan</span>
                                @else
                                    <span class="font-semibold">⚠️ Terlambat</span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Content -->
                <div class="p-8 space-y-6">
                    <!-- Anggota -->
                    <div class="pb-6 border-b border-gray-200">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"></path>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <p class="text-gray-600 text-sm font-medium">Anggota</p>
                                <p class="text-lg font-semibold text-gray-900 mt-1">
                                    {{ $peminjaman->anggota->nama }}
                                </p>
                                <p class="text-sm text-gray-500">{{ $peminjaman->anggota->email }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Buku -->
                    <div class="pb-6 border-b border-gray-200">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-purple-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.669 0-3.218.51-4.5 1.385A7.968 7.968 0 009 4.804z"></path>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <p class="text-gray-600 text-sm font-medium">Buku</p>
                                <p class="text-lg font-semibold text-gray-900 mt-1">
                                    {{ $peminjaman->buku->judul }}
                                </p>
                                <p class="text-sm text-gray-500">Pengarang: {{ $peminjaman->buku->pengarang }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Tanggal Pinjam -->
                    <div class="pb-6 border-b border-gray-200">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <p class="text-gray-600 text-sm font-medium">Tanggal Peminjaman</p>
                                <p class="text-lg font-semibold text-gray-900 mt-1">
                                    {{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d MMMM Y', locale: 'id') }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Tanggal Kembali -->
                    <div>
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <p class="text-gray-600 text-sm font-medium">Tanggal Pengembalian</p>
                                <p class="text-lg font-semibold text-gray-900 mt-1">
                                    @if($peminjaman->tanggal_kembali)
                                        {{ \Carbon\Carbon::parse($peminjaman->tanggal_kembali)->format('d MMMM Y', locale: 'id') }}
                                    @else
                                        <span class="text-yellow-600">Belum dikembalikan</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer Actions -->
                <div class="bg-gray-50 px-8 py-6 border-t border-gray-200 flex gap-4">
                    <a href="{{ route('peminjamans.edit', $peminjaman) }}" 
                       class="flex-1 inline-flex justify-center items-center px-6 py-3 bg-yellow-600 hover:bg-yellow-700 text-white font-semibold rounded-lg transition duration-300 shadow-md hover:shadow-lg">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                        Edit
                    </a>
                    <a href="{{ route('peminjamans.index') }}" 
                       class="flex-1 inline-flex justify-center items-center px-6 py-3 bg-gray-400 hover:bg-gray-500 text-white font-semibold rounded-lg transition duration-300">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        Kembali
                    </a>
                </div>
            </div>

            <!-- Status Info -->
            <div class="mt-6 p-4 {{ $peminjaman->status == 'dikembalikan' ? 'bg-green-50 border-l-4 border-green-500' : ($peminjaman->status == 'terlambat' ? 'bg-red-50 border-l-4 border-red-500' : 'bg-blue-50 border-l-4 border-blue-500') }} rounded-r-lg">
                <div class="flex items-start">
                    <svg class="w-5 h-5 {{ $peminjaman->status == 'dikembalikan' ? 'text-green-600' : ($peminjaman->status == 'terlambat' ? 'text-red-600' : 'text-blue-600') }} mt-0.5 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 5v8a2 2 0 01-2 2h-5l-5 4v-4H4a2 2 0 01-2-2V5a2 2 0 012-2h12a2 2 0 012 2zm-11-1a1 1 0 11-2 0 1 1 0 012 0z" clip-rule="evenodd"></path>
                    </svg>
                    <div>
                        @if($peminjaman->status == 'dikembalikan')
                            <p class="text-sm text-green-700"><strong>Buku sudah dikembalikan</strong> pada {{ \Carbon\Carbon::parse($peminjaman->tanggal_kembali)->format('d M Y') }}</p>
                        @elseif($peminjaman->status == 'terlambat')
                            <p class="text-sm text-red-700"><strong>Peminjaman Terlambat!</strong> Silakan segera kembalikan buku.</p>
                        @else
                            <p class="text-sm text-blue-700"><strong>Peminjaman Aktif</strong> - Buku masih dipinjam oleh anggota.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>