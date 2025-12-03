@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto bg-white p-6 rounded shadow">
    <h1 class="text-2xl font-bold mb-6">Order #{{ $order->id }}</h1>

    <p><strong>Customer:</strong> {{ $order->user->name ?? 'Guest' }}</p>
    <p><strong>Status:</strong> {{ ucfirst($order->status) }}</p>
    <p><strong>Total:</strong> £{{ number_format($order->total, 2) }}</p>
    <p><strong>Placed at:</strong> {{ $order->created_at->format('d M Y, H:i') }}</p>

    <hr class="my-4">

    <h2 class="text-xl font-bold mb-3">Items</h2>
    <table class="w-full border">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-2 text-left">Item</th>
                <th class="p-2 text-left">Quantity</th>
                <th class="p-2 text-left">Price</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
            <tr class="border-t">
                <td class="p-2">{{ $item->name }}</td>
                <td class="p-2">{{ $item->pivot->quantity }}</td>
                <td class="p-2">£{{ number_format($item->pivot->price, 2) }}</td>
            @endforeach
        </tbody>
    </table>

    <a href="{{ route('admin.orders.index') }}" class="mt-4 inline-block text-blue-600 hover:underline">← Back to Orders</a>
</div>
@endsection
