<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $items = Item::where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return view('items.index', compact('items'));
    }

    public function create()
    {
        return view('items.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
        ]);

        Item::create([
            'user_id' => $request->user()->id,
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()->route('dashboard')->with('success', 'Item added successfully.');
    }

    public function edit(Request $request, int $id)
    {
        $item = Item::where('id', $id)
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        return view('items.edit', compact('item'));
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
        ]);

        $item = Item::where('id', $id)
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        $item->update($validated);

        return redirect()->route('dashboard')->with('success', 'Item updated successfully.');
    }

    public function destroy(Request $request, int $id)
    {
        $item = Item::where('id', $id)
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        $item->delete();

        return redirect()->route('dashboard')->with('success', 'Item deleted successfully.');
    }
}
