<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Category;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index()
    {
        $inventories = Inventory::with('category')->latest()->get();
        return view('inventory.index', compact('inventories'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('inventory.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_barang' => 'required|unique:inventory,kode_barang',
            'nama_barang' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:Tersedia,Dipinjam,Rusak',
            'lokasi_barang' => 'required|string|max:255',
            'is_active' => 'required|boolean',
        ]);

        Inventory::create($request->all());

        return redirect()->route('inventory.index')->with('success', 'Barang berhasil ditambahkan.');
    }

    public function edit(Inventory $inventory)
    {
        $categories = Category::all();
        return view('inventory.edit', compact('inventory', 'categories'));
    }

    public function update(Request $request, Inventory $inventory)
    {
        $request->validate([
            'kode_barang' => 'required|unique:inventory,kode_barang,' . $inventory->id,
            'nama_barang' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:Tersedia,Dipinjam,Rusak',
            'lokasi_barang' => 'required|string|max:255',
            'is_active' => 'required|boolean',
        ]);

        $inventory->update($request->all());

        return redirect()->route('inventory.index')->with('success', 'Barang berhasil diperbarui.');
    }

    public function destroy(Inventory $inventory)
    {
        $inventory->delete();

        return redirect()->route('inventory.index')->with('success', 'Barang berhasil dihapus.');
    }
}
