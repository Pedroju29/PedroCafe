<?php

namespace App\Http\Controllers;


use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
public function checkout(Request $request)
    {
        if (! Auth::check()) {
            return redirect()->route('login')->with('info', 'Please log in to checkout.');
        }

        $cart = CartItem::with('item')->where('user_id', Auth::id())->get();
        if ($cart->isEmpty()) {
            return redirect()->route('menu.index')->with('info', 'Your cart is empty.');
        }

        DB::transaction(function() use (&$order, $cart) {
            $total = $cart->reduce(function($carry, $ci) {
                return $carry + ($ci->item->price * $ci->quantity);
            }, 0.0);

            $order = Order::create([
                'user_id' => Auth::id(),
                'total' => $total,
                'status' => 'pending'
            ]);

            foreach ($cart as $ci) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'item_id' => $ci->item->id,
                    'quantity' => $ci->quantity,
                    'price' => $ci->item->price,
                ]);
            }

            CartItem::where('user_id', Auth::id())->delete();
        });

        return redirect()->route('menu.index')->with('success', 'Order placed. ID: '.$order->id);
    }
}