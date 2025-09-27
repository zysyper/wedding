<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\catalogs;
use App\Models\orders;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalOrders = orders::count();
        $pendingOrders = orders::where('status', 'REQUESTED')->count();
        $approvedOrders = orders::where('status', 'APPROVED')->count();
        $totalCatalogs = catalogs::count();
        $recentOrders = orders::with('catalog')->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalOrders',
            'pendingOrders',
            'approvedOrders',
            'totalCatalogs',
            'recentOrders'
        ));
    }
}
