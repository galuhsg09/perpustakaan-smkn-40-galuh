<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}

                    <div class="mt-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Menu Perpustakaan</h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <a href="{{ route('anggotas.index') }}" class="block p-4 bg-blue-50 hover:bg-blue-100 rounded-lg border border-blue-200">
                                <h4 class="font-semibold text-blue-800">Kelola Anggota</h4>
                                <p class="text-blue-600 text-sm">Tambah, edit, dan hapus data anggota</p>
                            </a>
                            <a href="{{ route('bukus.index') }}" class="block p-4 bg-green-50 hover:bg-green-100 rounded-lg border border-green-200">
                                <h4 class="font-semibold text-green-800">Kelola Buku</h4>
                                <p class="text-green-600 text-sm">Tambah, edit, dan hapus data buku</p>
                            </a>
                            <a href="{{ route('peminjamans.index') }}" class="block p-4 bg-purple-50 hover:bg-purple-100 rounded-lg border border-purple-200">
                                <h4 class="font-semibold text-purple-800">Kelola Peminjaman</h4>
                                <p class="text-purple-600 text-sm">Lihat dan kelola data peminjaman</p>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
