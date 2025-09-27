<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\orders;
use App\Models\catalogs;

use App\Models\settings;

class HomeController extends Controller
{
    /**
     * Display the home page
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // Get featured catalogs (limit to 6 for homepage)
        $featuredCatalogs = catalogs::orderBy('created_at', 'desc')
            ->take(6)
            ->get();

        // Get website settings
        $settings = settings::first();

        // Get some statistics (optional)
        $totalOrders = orders::count();
        $totalCatalogs = catalogs::count();

        return view('pages.home', compact(
            'featuredCatalogs',
            'settings',
            'totalOrders',
            'totalCatalogs'
        ));
    }

    public function indexAbout()
    {
        // Get featured catalogs (limit to 6 for homepage)
        $featuredCatalogs = catalogs::orderBy('created_at', 'desc')
            ->take(6)
            ->get();

        // Get website settings
        $settings = settings::first();

        // Get some statistics (optional)
        $totalOrders = orders::count();
        $totalCatalogs = catalogs::count();

        return view('pages.about', compact(
            'featuredCatalogs',
            'settings',
            'totalOrders',
            'totalCatalogs'
        ));
    }

    public function catalog()
    {
        // Get featured catalogs (limit to 6 for homepage)
        $featuredCatalogs = catalogs::orderBy('created_at', 'desc')
            ->take(6)
            ->get();

        // Get website settings
        $settings = settings::first();

        // Get some statistics (optional)
        $totalOrders = orders::count();
        $totalCatalogs = catalogs::count();

        return view('pages.catalog', compact(
            'featuredCatalogs',
            'settings',
            'totalOrders',
            'totalCatalogs'
        ));
    }
}
