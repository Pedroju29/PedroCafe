@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4">
    <div class="bg-white rounded shadow p-6">
        <h1 class="text-2xl font-bold mb-2">{{ $item->name }}</h1>
        <p class="text-gray-700 mb-4">{{ $item->description }}</p>
        <p class="font-bold mb-4">£{{ number_format($item->price,2) }}</p>

        <form action="{{ route('cart.add', $item) }}" method="POST">
            @csrf
            <label>Qty</label>
            <input type="number" name="quantity" min="1" value="1" class="border ml-2 w-20 p-1">
            <button class="ml-3 px-3 py-1 bg-blue-600 text-black rounded">Add to cart</button>
        </form>
    </div>
</div>
@endsection
