@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4">
    <h1 class="text-3xl font-bold mb-6">Menu</h1>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
        @foreach($items as $item)
            <div class="bg-white rounded shadow">
                @if($item->image)
                    <img src="{{ asset('storage/'.$item->image) }}" class="w-full h-48 object-cover">
                @endif
                <div class="p-4">
                    <h3 class="font-semibold">{{ $item->name }}</h3>
                    <p class="text-sm text-gray-600">{{ Str::limit($item->description, 80) }}</p>
                    <div class="mt-3 flex items-center justify-between">
                        <span class="font-bold">£{{ number_format($item->price,2) }}</span>
                        <form action="{{ route('cart.add', $item) }}" method="POST">
                            @csrf
                            <input type="hidden" name="quantity" value="1">
                            <button class="px-3 py-1 bg-blue-600 text-black rounded">Add</button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-6 flex justify-center">
        {{ $items->links() }}
    </div>
</div>
@endsection
