@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4">
    <h1 class="text-2xl font-bold mb-4">Your Cart</h1>

    {{-- FIXED EMPTY CART CHECK --}}
    @if((empty($cart) || count($cart) === 0) && empty($sessionItems))
        <p>Your cart is empty. 
            <a href="{{ route('menu.index') }}" class="text-blue-600">Browse menu</a>
        </p>
    @endif

    <div class="bg-white rounded shadow p-4">
        <table class="w-full">
            <thead>
                <tr class="text-left">
                    <th>Item</th><th>Price</th><th>Qty</th><th>Subtotal</th><th></th>
                </tr>
            </thead>
            <tbody>
                {{-- DB cart items (for logged-in users) --}}
                @if(isset($cart) && $cart instanceof \Illuminate\Support\Collection)
                    @foreach($cart as $ci)
                        <tr class="border-t">
                            <td class="p-2">{{ $ci->item->name }}</td>
                            <td class="p-2">£{{ number_format($ci->item->price,2) }}</td>
                            <td class="p-2">
                                <form action="{{ route('cart.update', $ci) }}" method="POST" class="flex">
                                    @csrf
                                    <input type="number" name="quantity" value="{{ $ci->quantity }}" min="1" class="w-20 border p-1">
                                    <button class="ml-2 px-2 py-1 bg-gray-200">Update</button>
                                </form>
                            </td>
                            <td class="p-2">£{{ number_format($ci->item->price * $ci->quantity,2) }}</td>
                            <td class="p-2">
                                <form action="{{ route('cart.remove') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="cart_item_id" value="{{ $ci->id }}">
                                    <button class="px-2 py-1 bg-red-500 text-white rounded">Remove</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                @endif

                {{-- Session cart items for guests --}}
                @if(!empty($sessionItems))
                    @foreach($sessionItems as $si)
                        @if($si->item)
                            <tr class="border-t">
                                <td class="p-2">{{ $si->item->name }}</td>
                                <td class="p-2">£{{ number_format($si->item->price,2) }}</td>
                                <td class="p-2">
                                    <form action="{{ route('cart.add', $si->item) }}" method="POST" class="flex">
                                        @csrf
                                        <input type="number" name="quantity" value="{{ $si->quantity }}" min="1" class="w-20 border p-1">
                                        <button class="ml-2 px-2 py-1 bg-gray-200">Update</button>
                                    </form>
                                </td>
                                <td class="p-2">£{{ number_format($si->item->price * $si->quantity,2) }}</td>
                                <td class="p-2">
                                    <form action="{{ route('cart.remove') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="item_id" value="{{ $si->item->id }}">
                                        <button class="px-2 py-1 bg-red-500 text-black rounded">Remove</button>
                                    </form>
                                </td>
                            </tr>
                        @endif
                    @endforeach
                @endif
            </tbody>
        </table>

        <div class="mt-4 flex justify-end items-center space-x-4">
            <div class="text-lg font-bold">Total: £{{ number_format($total ?? 0,2) }}</div>
            <form action="{{ route('checkout') }}" method="POST">
                @csrf
                <button class="px-4 py-2 bg-green-600 text-black rounded">Checkout</button>
            </form>
        </div>
    </div>
</div>
@endsection
