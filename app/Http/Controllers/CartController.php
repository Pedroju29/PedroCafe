<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $cart = [];
        $sessionItems = [];
        $total = 0;

        if (Auth::check()) {

            // Logged-in user's database cart
            $cart = CartItem::with('item')
                ->where('user_id', Auth::id())
                ->get();

            // Load session cart if any
            $sessionCart = session('cart', []);
            if (!empty($sessionCart)) {

                $ids = array_keys($sessionCart);
                $items = Item::whereIn('id', $ids)->get()->keyBy('id');

                foreach ($sessionCart as $id => $data) {
                    if (isset($items[$id])) {
                        $sessionItems[] = (object)[
                            'item' => $items[$id],
                            'quantity' => $data['quantity']
                        ];
                    }
                }
            }

            // Calculate total
            foreach ($cart as $ci) {
                if ($ci->item) {
                    $total += $ci->item->price * $ci->quantity;
                }
            }

            foreach ($sessionItems as $si) {
                if ($si->item) {
                    $total += $si->item->price * $si->quantity;
                }
            }

            return view('cart.index', [
                'cart' => $cart,
                'sessionItems' => $sessionItems,
                'total' => $total
            ]);
        }

        // ------------------------------
        // Guest user (session cart only)
        // ------------------------------
        $sessionCart = session('cart', []);
        if (!empty($sessionCart)) {

            $ids = array_keys($sessionCart);
            $items = Item::whereIn('id', $ids)->get()->keyBy('id');

            foreach ($sessionCart as $id => $data) {
                if (isset($items[$id])) {
                    $cart[] = (object)[
                        'item' => $items[$id],
                        'quantity' => $data['quantity']
                    ];
                    $total += $items[$id]->price * $data['quantity'];
                }
            }
        }

        return view('cart.index', [
            'cart' => $cart,
            'sessionItems' => [],
            'total' => $total
        ]);
    }



    public function add(Request $request, Item $item)
    {
        $qty = max(1, (int)$request->input('quantity', 1));

        if (Auth::check()) {

            $cartItem = CartItem::firstOrCreate(
                ['user_id' => Auth::id(), 'item_id' => $item->id],
                ['quantity' => 0]
            );

            $cartItem->quantity += $qty;
            $cartItem->save();

        } else {

            $sessionCart = session('cart', []);

            if (isset($sessionCart[$item->id])) {
                $sessionCart[$item->id]['quantity'] += $qty;
            } else {
                $sessionCart[$item->id] = ['quantity' => $qty];
            }

            session(['cart' => $sessionCart]);
        }

        return back()->with('success', 'Added to cart.');
    }



    public function update(Request $request, CartItem $cartItem)
    {
        if ($cartItem->user_id !== Auth::id()) {
            abort(403);
        }

        $qty = max(1, (int)$request->input('quantity', 1));
        $cartItem->update(['quantity' => $qty]);

        return back()->with('success', 'Cart updated.');
    }



    public function remove(Request $request)
    {
        // Logged-in user removing DB item
        if (Auth::check() && $request->filled('cart_item_id')) {

            $ci = CartItem::findOrFail($request->input('cart_item_id'));

            if ($ci->user_id !== Auth::id()) {
                abort(403);
            }

            $ci->delete();
        }

        // Guest removing session item
        elseif ($request->filled('item_id')) {

            $sessionCart = session('cart', []);
            $id = $request->input('item_id');

            if (isset($sessionCart[$id])) {
                unset($sessionCart[$id]);
                session(['cart' => $sessionCart]);
            }
        }

        return back()->with('success', 'Item removed.');
    }
}
