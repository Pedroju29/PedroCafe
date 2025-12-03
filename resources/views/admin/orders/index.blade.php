@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-6">
    <h1 class="text-2xl font-bold mb-6">Orders</h1>

    <table class="min-w-full border bg-white rounded shadow">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-2 text-left">Order ID</th>
                <th class="p-2 text-left">Customer</th>
                <th class="p-2 text-left">Total (£)</th>
                <th class="p-2 text-left">Status</th>
                <th class="p-2 text-left">Updated</th>
                <th class="p-2 text-left">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
            <tr class="border-t">
                <td class="p-2">{{ $order->id }}</td>
                <td class="p-2">{{ $order->user->name ?? 'Guest' }}</td>
                <td class="p-2">£{{ number_format($order->total, 2) }}</td>
                <td class="p-2">
                    <form action="{{ route('admin.orders.status', $order) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <select name="status" onchange="this.form.submit()" class="border rounded p-1">
                            @foreach(['pending','preparing','ready','completed','cancelled'] as $status)
                                <option value="{{ $status }}" @selected($order->status === $status)>{{ ucfirst($status) }}</option>
                            @endforeach
                        </select>
                    </form>
                </td>
                <td class="p-2">{{ $order->updated_at->diffForHumans() }}</td>
                <td class="p-2">
                    <a href="{{ route('admin.orders.show', $order) }}" class="text-blue-600 hover:underline">View</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-6">{{ $orders->links() }}</div>
</div>
@endsection
