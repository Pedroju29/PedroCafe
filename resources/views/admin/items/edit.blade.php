@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-6 rounded shadow">
    <h1 class="text-2xl font-bold mb-4">Edit Item</h1>

    <form method="POST" action="{{ route('admin.items.update', $item) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label class="block mb-2 font-medium">Name</label>
        <input type="text" name="name" class="w-full border rounded p-2 mb-4" value="{{ $item->name }}" required>

        <label class="block mb-2 font-medium">Description</label>
        <textarea name="description" class="w-full border rounded p-2 mb-4" rows="3">{{ $item->description }}</textarea>

        <label class="block mb-2 font-medium">Price (£)</label>
        <input type="number" step="0.01" name="price" class="w-full border rounded p-2 mb-4" value="{{ $item->price }}" required>

        <label class="block mb-2 font-medium">Current Image</label>
        @if($item->image)
            <img src="{{ asset('storage/'.$item->image) }}" class="w-32 h-32 object-cover rounded mb-4">
        @endif

        <label class="block mb-2 font-medium">Replace Image</label>
        <input type="file" name="image" class="mb-4">

        <button type="submit" class="px-4 py-2 bg-blue-600 text-black rounded">Update</button>
    </form>
</div>
@endsection
