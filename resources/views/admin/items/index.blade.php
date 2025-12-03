@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Menu Items</h1>
        <a href="{{ route('admin.items.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">+ Add New Item</a>
    </div>

    <table class="min-w-full bg-white border rounded shadow">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-2 text-left">Image</th>
                <th class="p-2 text-left">Name</th>
                <th class="p-2 text-left">Price</th>
                <th class="p-2 text-left">Updated</th>
                <th class="p-2 text-left">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $item)
                <tr class="border-t">
                    <td class="p-2">
                        @if($item->image)
                            <img src="{{ asset('storage/'.$item->image) }}" alt="" class="w-16 h-16 object-cover rounded">
                        @endif
                    </td>
                    <td class="p-2">{{ $item->name }}</td>
                    <td class="p-2">£{{ number_format($item->price, 2) }}</td>
                    <td class="p-2">{{ $item->updated_at->diffForHumans() }}</td>
                    <td class="p-2 space-x-2">
                        <a href="{{ route('admin.items.edit', $item) }}" class="text-blue-600 hover:underline">Edit</a>
                        <form action="{{ route('admin.items.destroy', $item) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Delete this item?')" class="text-red-600 hover:underline">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-4">
        {{ $items->links() }}
    </div>
</div>
@endsection
