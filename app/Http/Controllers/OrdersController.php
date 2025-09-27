<?php

namespace App\Http\Controllers;

use App\Models\orders;
use App\Models\catalogs;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrdersController extends Controller
{
    // Menampilkan form pemesanan
    public function create(Request $request)
    {
        $catalogs = catalogs::all();
        $selectedCatalog = null;

        if ($request->has('catalog_id')) {
            $selectedCatalog = catalogs::where('catalog_id', $request->catalog_id)->first();
        }

        // settings untuk kontak (kalau ada)
        $settings = \App\Models\Settings::first();

        return view('pages.from', compact('catalogs', 'selectedCatalog', 'settings'));
    }

    // Menyimpan data pemesanan
    public function store(Request $request)
    {
        $request->validate([
            'catalog_id'      => 'required|exists:catalogs,catalog_id',
            'customer_name'   => 'required|string|max:255',
            'customer_email'  => 'required|email|max:255',
            'customer_phone'  => 'required|string|max:20',
            'wedding_date'    => 'required|date|after_or_equal:' . now()->addMonth()->format('Y-m-d'),
            'agree_terms'     => 'required',
        ]);

        $catalog = catalogs::where('catalog_id', $request->catalog_id)->firstOrFail();

        $order = orders::create([
            'order_number'   => orders::generateOrderNumber(),
            'catalog_id'     => $catalog->catalog_id,
            'customer_name'  => $request->customer_name,
            'customer_email' => $request->customer_email,
            'customer_phone' => $request->customer_phone,
            'wedding_date'   => $request->wedding_date,
            'total_price'    => $catalog->price,
            'status'         => 'REQUESTTED',
            'user_id'        => Auth::id(), // null jika belum login
        ]);

        return redirect()->route('home')
            ->with('success', 'Pemesanan Anda berhasil dikirim. Kami akan menghubungi Anda melalui email.');
    }

    // Halaman sukses (opsional)
    public function success($id)
    {
        $order = orders::findOrFail($id);
        return view('orders.success', compact('order'));
    }

    public function index()
    {
        return view('pages.from');
    }
}
