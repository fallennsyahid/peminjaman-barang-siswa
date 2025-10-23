@extends('layouts.app')

@section('content')
    <div class="container mx-auto p-6">
        <h1 class="text-2xl font-bold mb-4">Edit Kategori</h1>

        @if ($errors->any())
            <div class="bg-red-100 text-red-800 p-3 rounded mb-3">
                <ul class="list-disc ml-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('categories.update', $category->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label for="name" class="block font-medium mb-1">Nama Kategori</label>
                <input type="text" name="category_name" id="category_name"
                    value="{{ old('name', $category->category_name) }}" class="border p-2 rounded w-full text-black"
                    required>
            </div>

            <button class="bg-amber-500 text-white px-4 py-2 rounded hover:bg-amber-600">Update</button>
            <a href="{{ route('categories.index') }}" class="text-gray-600 ml-2">Batal</a>
        </form>
    </div>
@endsection
