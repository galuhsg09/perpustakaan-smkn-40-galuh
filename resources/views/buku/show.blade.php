<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-3xl text-gray-900">
                📖 Detail Buku
            </h2>
            <a href="{{ route('bukus.index') }}" class="text-gray-600 hover:text-gray-900">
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
                <div class="bg-gradient-to-r from-purple-600 to-purple-700 px-8 py-6">
                    <div class="flex items-center gap-4">
                        <div class="w-16 h-16 bg-white rounded-lg flex items-center justify-center">
                            <svg class="w-10 h-10 text-purple-600" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.669 0-3.218.51-4.5 1.385A7.968 7.968 0 009 4.804z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold text-white">{{ Str::limit($buku->judul, 50) }}</h3>
                            <p class="text-purple-100 text-sm">ID: #{{ $buku->id }}</p>
                        </div>
                    </div>
                </div>

                <!-- Content -->
                <div class="p-8 space-y-6">
                    <!-- Judul -->
                    <div class="pb-6 border-b border-gray-200">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C6.5 6.253 2 10.998 2 17s4.5 10.747 10 10.747c5.5 0 10-4.998 10-10.747S17.5 6.253 12 6.253z"></path>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <p class="text-gray-600 text-sm font-medium">Judul</p>
                                <p class="text-lg font-semibold text-gray-900 mt-1">
                                    {{ $buku->judul }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Pengarang -->
                    <div class="pb-6 border-b border-gray-200">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"></path>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <p class="text-gray-600 text-sm font-medium">Pengarang</p>
                                <p class="text-lg font-semibold text-gray-900 mt-1">
                                    {{ $buku->pengarang }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- ISBN -->
                    <div class="pb-6 border-b border-gray-200">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <p class="text-gray-600 text-sm font-medium">ISBN</p>
                                <p class="text-lg font-semibold text-gray-900 mt-1">
                                    <code class="bg-gray-100 px-3 py-1 rounded">{{ $buku->isbn }}</code>
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Kategori -->
                    <div class="pb-6 border-b border-gray-200">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <p class="text-gray-600 text-sm font-medium">Kategori</p>
                                <p class="text-lg font-semibold text-gray-900 mt-1">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full font-semibold text-sm bg-blue-100 text-blue-700">
                                        {{ $buku->kategori }}
                                    </span>
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Stok -->
                    <div class="pb-6 border-b border-gray-200">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m0 0l8 4m-8-4v10l8 4m0-10l8 4m-8-4v10M3 12a9 9 0 1018 0 9 9 0 01-18 0z"></path>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <p class="text-gray-600 text-sm font-medium">Stok Tersedia</p>
                                <div class="flex items-center gap-3 mt-2">
                                    <span class="inline-flex items-center justify-center w-12 h-12 rounded-full font-bold text-lg {{ $buku->stok > 0 ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                        {{ $buku->stok }}
                                    </span>
                                    <span class="text-sm text-gray-600">
                                        {{ $buku->stok > 0 ? 'Buku tersedia' : 'Buku tidak tersedia' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Gambar Cover -->
                    @if($buku->gambar)
                    <div>
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <p class="text-gray-600 text-sm font-medium">Cover Buku</p>
                                <div class="mt-2">
                                    <img src="{{ asset('storage/' . $buku->gambar) }}" alt="Cover Buku {{ $buku->judul }}" class="w-48 h-64 object-cover rounded-lg shadow-md border border-gray-200">
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Footer Actions -->
                <div class="bg-gray-50 px-8 py-6 border-t border-gray-200 flex gap-4">
                    <a href="{{ route('bukus.edit', $buku) }}" 
                       class="flex-1 inline-flex justify-center items-center px-6 py-3 bg-yellow-600 hover:bg-yellow-700 text-white font-semibold rounded-lg transition duration-300 shadow-md hover:shadow-lg">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                        Edit
                    </a>
                    <a href="{{ route('bukus.index') }}" 
                       class="flex-1 inline-flex justify-center items-center px-6 py-3 bg-gray-400 hover:bg-gray-500 text-white font-semibold rounded-lg transition duration-300">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        Kembali
                    </a>
                </div>
            </div>

            <!-- Info Card -->
            <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="bg-blue-50 rounded-lg p-4 border-l-4 border-blue-500">
                    <p class="text-sm text-blue-700"><strong>Status:</strong> Aktif</p>
                </div>
                <div class="bg-purple-50 rounded-lg p-4 border-l-4 border-purple-500">
                    <p class="text-sm text-purple-700"><strong>Ditambahkan:</strong> {{ $buku->created_at->format('d M Y') }}</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>