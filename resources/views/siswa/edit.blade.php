@extends('layouts.app')

@section('content')
<div class="flex items-center justify-center min-h-screen bg-gradient-to-b from-pink-200 via-rose-200 to-white p-6">
    <div class="w-full max-w-2xl bg-pink-100/80 p-8 rounded-2xl shadow-xl backdrop-blur-md border border-pink-300">
        <h1 class="text-2xl font-semibold text-pink-800 mb-6 border-b border-pink-300 pb-3">
            {{ isset($siswa) ? 'Edit Data Siswa' : 'Tambah Data Siswa' }}
        </h1>

        <form action="{{ isset($siswa) ? route('siswa.update',$siswa->id) : route('siswa.store') }}" 
              method="POST" 
              class="space-y-4 text-gray-800">
            @csrf
            @if(isset($siswa)) @method('PUT') @endif

            <div>
                <label class="block text-sm text-pink-900 mb-1">NISN</label>
                <input type="text" name="nisn" value="{{ old('nisn', $siswa->nisn ?? '') }}"
                    class="w-full px-4 py-2 rounded-lg bg-white text-gray-900 border border-pink-300 
                           focus:ring-2 focus:ring-pink-400 focus:border-pink-400 focus:outline-none">
            </div>

            <div>
                <label class="block text-sm text-pink-900 mb-1">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $siswa->nama_lengkap ?? '') }}"
                    class="w-full px-4 py-2 rounded-lg bg-white text-gray-900 border border-pink-300 
                           focus:ring-2 focus:ring-pink-400 focus:border-pink-400 focus:outline-none">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm text-pink-900 mb-1">Tempat Lahir</label>
                    <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $siswa->tempat_lahir ?? '') }}"
                        class="w-full px-4 py-2 rounded-lg bg-white text-gray-900 border border-pink-300 
                               focus:ring-2 focus:ring-pink-400 focus:border-pink-400 focus:outline-none">
                </div>
                <div>
                    <label class="block text-sm text-pink-900 mb-1">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $siswa->tanggal_lahir ?? '') }}"
                        class="w-full px-4 py-2 rounded-lg bg-white text-gray-900 border border-pink-300 
                               focus:ring-2 focus:ring-pink-400 focus:border-pink-400 focus:outline-none">
                </div>
            </div>

            <div>
                <label class="block text-sm text-pink-900 mb-1">Alamat</label>
                <textarea name="alamat" rows="2"
                    class="w-full px-4 py-2 rounded-lg bg-white text-gray-900 border border-pink-300 
                           focus:ring-2 focus:ring-pink-400 focus:border-pink-400 focus:outline-none">{{ old('alamat', $siswa->alamat ?? '') }}</textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm text-pink-900 mb-1">Jurusan</label>
                    <input type="text" name="jurusan" value="{{ old('jurusan', $siswa->jurusan ?? '') }}"
                        class="w-full px-4 py-2 rounded-lg bg-white text-gray-900 border border-pink-300 
                               focus:ring-2 focus:ring-pink-400 focus:border-pink-400 focus:outline-none">
                </div>
                <div>
                    <label class="block text-sm text-pink-900 mb-1">Angkatan</label>
                    <input type="text" name="angkatan" value="{{ old('angkatan', $siswa->angkatan ?? '') }}"
                        class="w-full px-4 py-2 rounded-lg bg-white text-gray-900 border border-pink-300 
                               focus:ring-2 focus:ring-pink-400 focus:border-pink-400 focus:outline-none">
                </div>
            </div>

            <div>
                <label class="block text-sm text-pink-900 mb-1">No HP</label>
                <input type="text" name="no_hp" value="{{ old('no_hp', $siswa->no_hp ?? '') }}"
                    class="w-full px-4 py-2 rounded-lg bg-white text-gray-900 border border-pink-300 
                           focus:ring-2 focus:ring-pink-400 focus:border-pink-400 focus:outline-none">
            </div>

            <div class="flex justify-between pt-4">
                <a href="{{ route('siswa.index') }}" 
                   class="bg-pink-200 hover:bg-pink-300 transition px-4 py-2 rounded-lg text-pink-800 shadow-md">
                   Kembali
                </a>
                <button type="submit" 
                        class="bg-pink-500 hover:bg-pink-600 transition px-4 py-2 rounded-lg text-white shadow-md">
                    {{ isset($siswa) ? 'Update' : 'Simpan' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
