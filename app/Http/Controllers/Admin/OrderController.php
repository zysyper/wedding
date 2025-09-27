<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\OrderApproved;
use App\Models\orders;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class OrderController extends Controller
{
    public function index()
    {
        $orders = orders::with('catalog')->latest()->paginate(10);
        return view('admin.orders.index', compact('orders'));
    }

    public function show(orders $order)
    {
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, orders $order)
    {
        $request->validate([
            'status' => 'required|in:REQUESTED,APPROVED'
        ]);

        $order->update(['status' => $request->status]);

        // Send email notification
        if ($request->status === 'APPROVED') {
            Mail::to($order->customer_email)->send(new OrderApproved($order));
        }

        return redirect()->route('admin.orders.index')
            ->with('success', 'Status pesanan berhasil diupdate');
    }

    public function report()
    {
        $orders = orders::with('catalog')->get();
        return view('admin.orders.report', compact('orders'));
    }
}
