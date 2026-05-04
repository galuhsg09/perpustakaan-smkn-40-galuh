<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-3xl text-gray-900">
                ✏️ Edit Peminjaman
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
                <div class="p-8">
                    <form action="{{ route('peminjamans.update', $peminjaman) }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <!-- Anggota Field (Read-only) -->
                        <div>
                            <label for="anggota_nama" class="block text-sm font-semibold text-gray-900 mb-2">
                                Anggota
                            </label>
                            <input type="text" 
                                   id="anggota_nama" 
                                   value="{{ $peminjaman->anggota->nama }}"
                                   class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg bg-gray-100 cursor-not-allowed"
                                   disabled>
                        </div>

                        <!-- Buku Field (Read-only) -->
                        <div>
                            <label for="buku_judul" class="block text-sm font-semibold text-gray-900 mb-2">
                                Buku
                            </label>
                            <input type="text" 
                                   id="buku_judul" 
                                   value="{{ $peminjaman->buku->judul }}"
                                   class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg bg-gray-100 cursor-not-allowed"
                                   disabled>
                        </div>

                        <!-- Tanggal Pinjam Field (Read-only) -->
                        <div>
                            <label for="tanggal_pinjam_view" class="block text-sm font-semibold text-gray-900 mb-2">
                                Tanggal Peminjaman
                            </label>
                            <input type="text" 
                                   id="tanggal_pinjam_view" 
                                   value="{{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d M Y') }}"
                                   class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg bg-gray-100 cursor-not-allowed"
                                   disabled>
                        </div>

                        <!-- Tanggal Kembali Field -->
                        <div>
                            <label for="tanggal_kembali" class="block text-sm font-semibold text-gray-900 mb-2">
                                Tanggal Pengembalian
                            </label>
                            <input type="date" 
                                   id="tanggal_kembali" 
                                   name="tanggal_kembali" 
                                   value="{{ old('tanggal_kembali', $peminjaman->tanggal_kembali) }}"
                                   class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-green-500 transition duration-200 @error('tanggal_kembali') border-red-500 @enderror">
                            @error('tanggal_kembali')
                                <p class="mt-2 text-sm text-red-600 flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Status Field -->
                        <div>
                            <label for="status" class="block text-sm font-semibold text-gray-900 mb-2">
                                Status Peminjaman <span class="text-red-500">*</span>
                            </label>
                            <select id="status" 
                                    name="status" 
                                    class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-green-500 transition duration-200 @error('status') border-red-500 @enderror"
                                    required>
                                <option value="dipinjam" {{ old('status', $peminjaman->status) == 'dipinjam' ? 'selected' : '' }}>
                                    📚 Dipinjam
                                </option>
                                <option value="dikembalikan" {{ old('status', $peminjaman->status) == 'dikembalikan' ? 'selected' : '' }}>
                                    ✅ Dikembalikan
                                </option>
                                <option value="terlambat" {{ old('status', $peminjaman->status) == 'terlambat' ? 'selected' : '' }}>
                                    ⚠️ Terlambat
                                </option>
                            </select>
                            @error('status')
                                <p class="mt-2 text-sm text-red-600 flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Form Actions -->
                        <div class="flex gap-4 pt-6 border-t border-gray-200">
                            <button type="submit" class="flex-1 inline-flex justify-center items-center px-6 py-3 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-lg transition duration-300 shadow-md hover:shadow-lg">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                Perbarui Peminjaman
                            </button>
                            <a href="{{ route('peminjamans.index') }}" class="flex-1 inline-flex justify-center items-center px-6 py-3 bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold rounded-lg transition duration-300">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Info Box -->
            <div class="mt-6 p-4 bg-blue-50 border-l-4 border-blue-500 rounded-r-lg">
                <div class="flex items-start">
                    <svg class="w-5 h-5 text-blue-600 mt-0.5 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 5v8a2 2 0 01-2 2h-5l-5 4v-4H4a2 2 0 01-2-2V5a2 2 0 012-2h12a2 2 0 012 2zm-11-1a1 1 0 11-2 0 1 1 0 012 0z" clip-rule="evenodd"></path>
                    </svg>
                    <div>
                        <p class="text-sm text-blue-700"><strong>Info:</strong> Perbarui status peminjaman dan tanggal pengembalian untuk mencatat pengembalian buku.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>