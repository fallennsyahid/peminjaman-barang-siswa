@extends('layouts.app')

@section('content')
<div class="flex justify-center items-center min-h-screen bg-gradient-to-r from-pink-200 via-rose-200 to-white">
    <div class="w-full max-w-2xl bg-pink-100/80 backdrop-blur-md p-8 rounded-xl shadow-lg border border-pink-300">
        <h1 class="text-2xl font-bold mb-6 text-pink-800 border-b border-pink-300 pb-3">
            Tambah Data Siswa
        </h1>

        <form action="{{ route('siswa.store') }}" method="POST" class="space-y-4 text-gray-800">
            @csrf
            <div>
                <label for="nisn" class="block font-medium text-pink-900">NISN</label>
                <input type="text" name="nisn" id="nisn"
                       class="w-full mt-1 p-2 rounded-lg bg-white text-gray-900 border border-pink-300 
                              focus:ring-2 focus:ring-pink-400 focus:border-pink-400"
                       required>
            </div>

            <div>
                <label for="nama_lengkap" class="block font-medium text-pink-900">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" id="nama_lengkap"
                       class="w-full mt-1 p-2 rounded-lg bg-white text-gray-900 border border-pink-300 
                              focus:ring-2 focus:ring-pink-400 focus:border-pink-400"
                       required>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="tempat_lahir" class="block font-medium text-pink-900">Tempat Lahir</label>
                    <input type="text" name="tempat_lahir" id="tempat_lahir"
                           class="w-full mt-1 p-2 rounded-lg bg-white text-gray-900 border border-pink-300 
                                  focus:ring-2 focus:ring-pink-400 focus:border-pink-400">
                </div>
                <div>
                    <label for="tanggal_lahir" class="block font-medium text-pink-900">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" id="tanggal_lahir"
                           class="w-full mt-1 p-2 rounded-lg bg-white text-gray-900 border border-pink-300 
                                  focus:ring-2 focus:ring-pink-400 focus:border-pink-400">
                </div>
            </div>

            <div>
                <label for="alamat" class="block font-medium text-pink-900">Alamat</label>
                <textarea name="alamat" id="alamat" rows="2"
                          class="w-full mt-1 p-2 rounded-lg bg-white text-gray-900 border border-pink-300 
                                 focus:ring-2 focus:ring-pink-400 focus:border-pink-400"></textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="jurusan" class="block font-medium text-pink-900">Jurusan</label>
                    <input type="text" name="jurusan" id="jurusan"
                           class="w-full mt-1 p-2 rounded-lg bg-white text-gray-900 border border-pink-300 
                                  focus:ring-2 focus:ring-pink-400 focus:border-pink-400">
                </div>
                <div>
                    <label for="angkatan" class="block font-medium text-pink-900">Angkatan</label>
                    <input type="text" name="angkatan" id="angkatan"
                           class="w-full mt-1 p-2 rounded-lg bg-white text-gray-900 border border-pink-300 
                                  focus:ring-2 focus:ring-pink-400 focus:border-pink-400">
                </div>
            </div>

            <div>
                <label for="no_hp" class="block font-medium text-pink-900">No HP</label>
                <input type="text" name="no_hp" id="no_hp"
                       class="w-full mt-1 p-2 rounded-lg bg-white text-gray-900 border border-pink-300 
                              focus:ring-2 focus:ring-pink-400 focus:border-pink-400">
            </div>

            <div class="flex justify-end space-x-3 pt-4">
                <a href="{{ route('siswa.index') }}"
                   class="px-4 py-2 rounded-lg border border-pink-400 text-pink-700 hover:bg-pink-200 transition">
                    Kembali
                </a>
                <button type="submit"
                        class="px-5 py-2 rounded-lg bg-pink-500 hover:bg-pink-600 text-white shadow transition">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
