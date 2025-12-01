@extends('layouts.app')

@section('content')
<div class="card max-w-xl mx-auto">
    <h1 class="text-2xl font-semibold mb-4">Create New Item</h1>

    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 p-3 rounded mb-4">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('barang.store') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label for="name" class="block text-gray-700">Name</label>
            <input id="name" type="text" name="name" class="form-input" value="{{ old('name') }}" required />
        </div>
        <div>
            <label for="description" class="block text-gray-700">Description</label>
            <textarea id="description" name="description" class="form-input" rows="4" required>{{ old('description') }}</textarea>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label for="price" class="block text-gray-700">Price</label>
                <input id="price" type="number" name="price" class="form-input" value="{{ old('price') }}" required />
            </div>
            <div>
                <label for="stock" class="block text-gray-700">Stock</label>
                <input id="stock" type="number" name="stock" class="form-input" value="{{ old('stock') }}" required />
            </div>
        </div>
        <div class="flex items-center space-x-2">
            <button type="submit" class="btn">Create Item</button>
            <a href="{{ route('barang.index') }}" class="text-gray-600 hover:underline">Cancel</a>
        </div>
    </form>
</div>
@endsection