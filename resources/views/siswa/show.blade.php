@extends('layouts.app')

@section('content')
<div class="w-full max-w-lg bg-pink-100 p-6 rounded-2xl shadow-lg">
    <h1 class="text-xl font-bold text-pink-700 mb-6">Detail Siswa</h1>

    <div class="space-y-4 text-gray-800">
        <div>
            <span class="font-semibold text-pink-700">NISN:</span>
            <p class="ml-2">{{ $siswa->nisn }}</p>
        </div>
        <div>
            <span class="font-semibold text-pink-700">Nama Lengkap:</span>
            <p class="ml-2">{{ $siswa->nama_lengkap }}</p>
        </div>
        <div>
            <span class="font-semibold text-pink-700">Tempat Lahir:</span>
            <p class="ml-2">{{ $siswa->tempat_lahir }}</p>
        </div>
        <div>
            <span class="font-semibold text-pink-700">Tanggal Lahir:</span>
            <p class="ml-2">{{ $siswa->tanggal_lahir }}</p>
        </div>
        <div>
            <span class="font-semibold text-pink-700">Alamat:</span>
            <p class="ml-2">{{ $siswa->alamat }}</p>
        </div>
        <div>
            <span class="font-semibold text-pink-700">Jurusan:</span>
            <p class="ml-2">{{ $siswa->jurusan }}</p>
        </div>
        <div>
            <span class="font-semibold text-pink-700">Angkatan:</span>
            <p class="ml-2">{{ $siswa->angkatan }}</p>
        </div>
        <div>
            <span class="font-semibold text-pink-700">No HP:</span>
            <p class="ml-2">{{ $siswa->no_hp }}</p>
        </div>
    </div>

    <div class="mt-6 flex justify-end">
        <a href="{{ route('siswa.index') }}" 
           class="bg-pink-600 hover:bg-pink-700 text-white px-4 py-2 rounded-lg shadow">
            Kembali
        </a>
    </div>
</div>
@endsection
