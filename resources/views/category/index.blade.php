@extends('layouts.app')

@section('content')
    <div class="w-full max-w-7xl bg-pink-950/40 p-6 rounded-2xl shadow-lg backdrop-blur-md mx-auto">
        <h1 class="text-2xl font-bold text-pink-300 mb-6">Daftar Kategori</h1>

        <!-- Tombol Tambah -->
        <div class="flex justify-between items-center mb-4">
            <a href="{{ route('categories.create') }}"
                class="bg-pink-700 hover:bg-pink-800 text-white px-4 py-2 rounded-lg shadow">
                Tambah Kategori
            </a>
        </div>

        <!-- Notifikasi -->
        @if (session('success'))
            <div class="bg-green-900 text-green-200 px-3 py-2 rounded-lg mb-3 border border-green-700">
                {{ session('success') }}
            </div>
        @endif

        <!-- Tabel -->
        <div class="overflow-x-auto">
            <table class="w-full border border-gray-700 text-sm rounded-lg overflow-hidden" id="categoryTable">
                <thead>
                    <tr class="bg-purple-900 text-purple-200">
                        <th class="border border-gray-700 px-3 py-2 text-left w-16">#</th>
                        <th class="border border-gray-700 px-3 py-2 text-left">Nama Kategori</th>
                        <th class="border border-gray-700 px-3 py-2 text-center w-48">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)
                        <tr class="hover:bg-purple-950/40 transition">
                            <td class="border border-gray-700 px-3 py-2">{{ $loop->iteration }}</td>
                            <td class="border border-gray-700 px-3 py-2">{{ $category->category_name }}</td>
                            <td class="border border-gray-700 px-3 py-2 text-center space-x-2">
                                <a href="{{ route('categories.edit', $category->id) }}"
                                    class="bg-yellow-600 hover:bg-yellow-700 text-white px-3 py-1 rounded-lg shadow">
                                    Edit
                                </a>
                                <form action="{{ route('categories.destroy', $category->id) }}" method="POST"
                                    class="inline" onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="bg-red-700 hover:bg-red-800 text-white px-3 py-1 rounded-lg shadow">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center py-4 text-gray-400">Belum ada kategori</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
