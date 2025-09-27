<?php

namespace App\Http\Controllers;

use App\Models\Catalogs; // pastikan nama modelnya sama persis
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Catalogs::query();

        // Search
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('description', 'LIKE', "%{$search}%");
            });
        }

        // Filter harga
        if ($request->has('price_range') && !empty($request->price_range) && $request->price_range !== 'custom') {
            $priceRange = explode('-', $request->price_range);
            if (count($priceRange) == 2) {
                $query->whereBetween('price', [(int)$priceRange[0], (int)$priceRange[1]]);
            }
        }

        if ($request->has('min_price') && !empty($request->min_price)) {
            $query->where('price', '>=', (int)$request->min_price);
        }

        if ($request->has('max_price') && !empty($request->max_price)) {
            $query->where('price', '<=', (int)$request->max_price);
        }

        // Sort
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');

        $allowedSortBy = ['name', 'price', 'created_at'];
        $allowedSortOrder = ['asc', 'desc'];

        if (in_array($sortBy, $allowedSortBy) && in_array($sortOrder, $allowedSortOrder)) {
            $query->orderBy($sortBy, $sortOrder);
        } else {
            $query->orderBy('created_at', 'desc');
        }

        if ($sortBy !== 'created_at') {
            $query->orderBy('created_at', 'desc');
        }

        // Pagination
        $perPage = $request->get('per_page', 12);
        $perPage = in_array($perPage, [8, 12, 16, 24]) ? $perPage : 12;

        $catalogs = $query->paginate($perPage)->appends($request->query());

        // Range harga min/max
        $priceRange = Catalogs::selectRaw('MIN(price) as min_price, MAX(price) as max_price')
            ->first();

        // Featured
        $featuredCatalogs = Catalogs::limit(3)->get();

        return view('pages.catalogs.index', compact('catalogs', 'priceRange', 'featuredCatalogs'));
    }

    /**
     * Display the specified resource.
     */
    public function show($catalog_id)
    {
        $catalog = Catalogs::where('catalog_id', $catalog_id)->firstOrFail();

        $relatedCatalogs = Catalogs::where('catalog_id', '!=', $catalog->catalog_id)
            ->whereBetween('price', [
                $catalog->price * 0.8,
                $catalog->price * 1.2
            ])
            ->limit(3)
            ->get();

        return view('pages.catalogs.show', compact('catalog', 'relatedCatalogs'));
    }
}
