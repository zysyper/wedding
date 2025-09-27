<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\catalogs;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CatalogController extends Controller
{
    public function index()
    {
        $catalogs = catalogs::latest()->paginate(10);
        return view('admin.catalogs.index', compact('catalogs'));
    }

    public function create()
    {
        return view('admin.catalogs.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:80',
            'description' => 'nullable',
            'price' => 'required|numeric|min:0',
            'images' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('images')) {
            $data['images'] = $request->file('images')->store('catalogs', 'public');
        }

        catalogs::create($data);

        return redirect()->route('admin.catalogs.index')
            ->with('success', 'Catalog berhasil ditambahkan');
    }

    public function edit(catalogs $catalog)
    {
        return view('admin.catalogs.edit', compact('catalog'));
    }

    public function update(Request $request, catalogs $catalog)
    {
        $request->validate([
            'name' => 'required|max:80',
            'description' => 'nullable',
            'price' => 'required|numeric|min:0',
            'images' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('images')) {
            if ($catalog->images) {
                Storage::disk('public')->delete($catalog->images);
            }
            $data['images'] = $request->file('images')->store('catalogs', 'public');
        }

        $catalog->update($data);

        return redirect()->route('admin.catalogs.index')
            ->with('success', 'Catalog berhasil diupdate');
    }

    public function destroy(catalogs $catalog)
    {
        if ($catalog->images) {
            Storage::disk('public')->delete($catalog->images);
        }

        $catalog->delete();

        return redirect()->route('admin.catalogs.index')
            ->with('success', 'Catalog berhasil dihapus');
    }
}
