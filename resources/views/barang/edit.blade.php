@extends('layouts.app')

@section('content')
<div class="card max-w-xl mx-auto">
    <h1 class="text-2xl font-semibold mb-4">Edit Item</h1>

    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 p-3 rounded mb-4">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('barang.update', $barang->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label for="name" class="block text-gray-700">Name</label>
            <input id="name" type="text" name="name" class="form-input" value="{{ old('name', $barang->name) }}" required />
        </div>

        <div>
            <label for="description" class="block text-gray-700">Description</label>
            <textarea id="description" name="description" class="form-input" rows="4" required>{{ old('description', $barang->description) }}</textarea>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label for="price" class="block text-gray-700">Price</label>
                <input id="price" type="number" name="price" class="form-input" value="{{ old('price', $barang->price) }}" required />
            </div>

            <div>
                <label for="stock" class="block text-gray-700">Stock</label>
                <input id="stock" type="number" name="stock" class="form-input" value="{{ old('stock', $barang->stock) }}" required />
            </div>
        </div>

        <div class="flex items-center space-x-2">
            <button type="submit" class="btn">Update Item</button>
            <a href="{{ route('barang.index') }}" class="text-gray-600 hover:underline">Cancel</a>
        </div>
    </form>

</div>
@endsection
