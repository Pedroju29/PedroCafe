<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;

class MenuController extends Controller
{
    public function index()
    {
       $items = Item::paginate(12);
        return view('menu.index', compact('items'));
    }

    public function show(Item $item)
    {
        return view('menu.show', compact('item'));
    }
}
