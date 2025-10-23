@extends('layouts.app')

@section('content')
    <div class="w-full max-w-7xl bg-pink-950/40 p-6 rounded-2xl shadow-lg backdrop-blur-md">
        <h1 class="text-2xl font-bold text-pink-300 mb-6">Daftar Siswa</h1>

        <!-- Tombol Tambah & Pencarian -->
        <div class="flex justify-between items-center mb-4">
            <a href="{{ route('siswa.create') }}"
                class="bg-pink-700 hover:bg-pink-800 text-white px-4 py-2 rounded-lg shadow">
                Tambah Siswa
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
            <table class="w-full border border-gray-700 text-sm rounded-lg overflow-hidden" id="myTable">
                <thead>
                    <tr class="bg-purple-900 text-purple-200">
                        <th class="border border-gray-700 px-3 py-2 text-left">NISN</th>
                        <th class="border border-gray-700 px-3 py-2 text-left">Nama</th>
                        <th class="border border-gray-700 px-3 py-2 text-left">Jurusan</th>
                        <th class="border border-gray-700 px-3 py-2 text-left">Angkatan</th>
                        <th class="border border-gray-700 px-3 py-2 text-left">No HP</th>
                        <th class="border border-gray-700 px-3 py-2 text-left">Alamat</th> {{-- Tambahan --}}
                        <th class="border border-gray-700 px-3 py-2 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $siswa)
                        <tr class="hover:bg-purple-950/40 transition">
                            <td class="border border-gray-700 px-3 py-2">{{ $siswa->nisn }}</td>
                            <td class="border border-gray-700 px-3 py-2">{{ $siswa->nama_lengkap }}</td>
                            <td class="border border-gray-700 px-3 py-2">{{ $siswa->jurusan }}</td>
                            <td class="border border-gray-700 px-3 py-2">{{ $siswa->angkatan }}</td>
                            <td class="border border-gray-700 px-3 py-2">{{ $siswa->no_hp }}</td>
                            <td class="border border-gray-700 px-3 py-2">{{ $siswa->alamat }}</td> {{-- Tambahan --}}
                            <td class="border border-gray-700 px-3 py-2 text-center space-x-2">
                                <a href="{{ route('siswa.show', $siswa->id) }}"
                                    class="bg-green-700 hover:bg-green-800 text-white px-3 py-1 rounded-lg shadow">
                                    Lihat
                                </a>
                                <a href="{{ route('siswa.edit', $siswa->id) }}"
                                    class="bg-yellow-600 hover:bg-yellow-700 text-white px-3 py-1 rounded-lg shadow">
                                    Edit
                                </a>
                                <form action="{{ route('siswa.destroy', $siswa->id) }}" method="POST" class="inline"
                                    onsubmit="return confirm('Yakin mau hapus data ini?')">
                                    @csrf @method('DELETE')
                                    <button class="bg-red-700 hover:bg-red-800 text-white px-3 py-1 rounded-lg shadow">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-gray-400">Tidak ada data siswa</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-4 text-gray-300">
            {{ $data->links() }}
        </div>
    </div>
@endsection
