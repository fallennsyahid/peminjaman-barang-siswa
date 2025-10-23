@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto bg-purple-950/40 p-6 rounded-2xl shadow-lg backdrop-blur-md">

        <div class="flex justify-between items-center mb-5">
            <h1 class="text-2xl font-bold text-pink-300">📦 Daftar Barang</h1>
            <a href="{{ route('inventory.create') }}"
                class="bg-pink-700 hover:bg-pink-800 text-white px-4 py-2 rounded-lg shadow">
                + Tambah Barang
            </a>
        </div>

        @if (session('success'))
            <div class="bg-green-900 text-green-200 px-3 py-2 rounded-lg mb-3 border border-green-700">
                {{ session('success') }}
            </div>
        @endif

        <div class="overflow-x-auto">
            <table class="w-full border border-gray-700 text-sm rounded-lg overflow-hidden">
                <thead class="bg-purple-900 text-purple-200">
                    <tr>
                        <th class="px-3 py-2 text-left">Kode</th>
                        <th class="px-3 py-2 text-left">Nama Barang</th>
                        <th class="px-3 py-2 text-left">Kategori</th>
                        <th class="px-3 py-2 text-left">Status</th>
                        <th class="px-3 py-2 text-left">Lokasi</th>
                        <th class="px-3 py-2 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($inventories as $inv)
                        <tr class="hover:bg-purple-950/40 transition">
                            <td class="border border-gray-700 px-3 py-2">{{ $inv->kode_barang }}</td>
                            <td class="border border-gray-700 px-3 py-2">{{ $inv->nama_barang }}</td>
                            <td class="border border-gray-700 px-3 py-2">{{ $inv->category->category_name ?? '-' }}</td>
                            <td class="border border-gray-700 px-3 py-2">
                                <span
                                    class="px-2 py-1 rounded text-xs
                                @if ($inv->status == 'Tersedia') bg-green-800 text-green-100
                                @elseif($inv->status == 'Dipinjam') bg-yellow-800 text-yellow-100
                                @else bg-red-800 text-red-100 @endif">
                                    {{ $inv->status }}
                                </span>
                            </td>
                            <td class="border border-gray-700 px-3 py-2">{{ $inv->lokasi_barang }}</td>
                            <td class="border border-gray-700 px-3 py-2 text-center space-x-2">
                                <a href="{{ route('inventory.edit', $inv->id) }}"
                                    class="bg-amber-500 hover:bg-amber-600 text-white px-3 py-1 rounded">
                                    Edit
                                </a>
                                <form action="{{ route('inventory.destroy', $inv->id) }}" method="POST" class="inline"
                                    onsubmit="return confirm('Yakin ingin menghapus barang ini?')">
                                    @csrf @method('DELETE')
                                    <button class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-gray-400">Belum ada data barang.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
