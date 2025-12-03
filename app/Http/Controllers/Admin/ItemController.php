<?php

namespace App\Http\Controllers\Admin;


use App\Http\Controllers\Controller;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ItemController extends Controller
{
  public function __construct()
    { // Only authenticated admin users can access this controller
        $this->middleware(['auth','admin']);
    }

    public function index()
    {   // Paginate items (12 per page) for admin item list
        $items = Item::paginate(12);// Load the admin items listing page
        return view('admin.items.index', compact('items'));
    }

    public function create()
    {
        return view('admin.items.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'=>'required|string|max:255',
            'description'=>'nullable|string',
            'price'=>'required|numeric|min:0',
            'category'=>'nullable|string|max:100',
            'image'=>'nullable|image|max:4096',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('items','public');
        }

        Item::create($data);
        return redirect()->route('admin.items.index')->with('success','Item created.');
    }

    public function edit(Item $item)
    {
        return view('admin.items.edit', compact('item'));
    }

    public function update(Request $request, Item $item)
    {
        $data = $request->validate([
            'name'=>'required|string|max:255',
            'description'=>'nullable|string',
            'price'=>'required|numeric|min:0',
            'category'=>'nullable|string|max:100',
            'image'=>'nullable|image|max:4096',
        ]);

        if ($request->hasFile('image')) {
            if ($item->image) Storage::disk('public')->delete($item->image);
            $data['image'] = $request->file('image')->store('items','public');
        }

        $item->update($data);
        return redirect()->route('admin.items.index')->with('success','Item updated.');
    }

    public function destroy(Item $item)
    {
        if ($item->image) Storage::disk('public')->delete($item->image);
        $item->delete();
        return back()->with('success','Item deleted.');
    }
}