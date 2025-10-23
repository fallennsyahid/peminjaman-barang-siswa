@extends('layouts.app')

@section('content')
    <div class="max-w-3xl mx-auto bg-purple-950/40 p-6 rounded-2xl shadow-lg backdrop-blur-md">
        <h1 class="text-2xl font-bold text-pink-300 mb-6">Tambah Barang</h1>

        <form action="{{ route('inventory.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-pink-200 mb-1">Kode Barang</label>
                <input type="text" name="kode_barang" value="{{ old('kode_barang') }}"
                    class="w-full p-2 rounded border border-gray-700 bg-purple-900/30 text-white" required>
            </div>

            <div>
                <label class="block text-pink-200 mb-1">Nama Barang</label>
                <input type="text" name="nama_barang" value="{{ old('nama_barang') }}"
                    class="w-full p-2 rounded border border-gray-700 bg-purple-900/30 text-white" required>
            </div>

            <div>
                <label class="block text-pink-200 mb-1">Kategori</label>
                <select name="category_id" class="w-full p-2 rounded border border-gray-700 bg-purple-900/30 text-white"
                    required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->category_name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-pink-200 mb-1">Deskripsi</label>
                <textarea name="deskripsi" rows="3" class="w-full p-2 rounded border border-gray-700 bg-purple-900/30 text-white">{{ old('deskripsi') }}</textarea>
            </div>

            <div>
                <label class="block text-pink-200 mb-1">Status</label>
                <select name="status" class="w-full p-2 rounded border border-gray-700 bg-purple-900/30 text-white"
                    required>
                    <option value="Tersedia">Tersedia</option>
                    <option value="Dipinjam">Dipinjam</option>
                    <option value="Rusak">Rusak</option>
                </select>
            </div>

            <div>
                <label class="block text-pink-200 mb-1">Lokasi Barang</label>
                <input type="text" name="lokasi_barang" value="{{ old('lokasi_barang') }}"
                    class="w-full p-2 rounded border border-gray-700 bg-purple-900/30 text-white" required>
            </div>

            <div>
                <label class="block text-pink-200 mb-1">Aktif?</label>
                <select name="is_active" class="w-full p-2 rounded border border-gray-700 bg-purple-900/30 text-white"
                    required>
                    <option value="1">Ya</option>
                    <option value="0">Tidak</option>
                </select>
            </div>

            <div class="flex justify-end gap-3 mt-4">
                <a href="{{ route('inventory.index') }}" class="px-4 py-2 rounded bg-gray-700 text-white hover:bg-gray-800">
                    Batal
                </a>
                <button class="px-4 py-2 rounded bg-pink-700 text-white hover:bg-pink-800">
                    Simpan
                </button>
            </div>
        </form>
    </div>
@endsection
