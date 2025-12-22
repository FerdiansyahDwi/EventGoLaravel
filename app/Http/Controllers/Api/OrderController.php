<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    // 1. GET: Ambil Tiket Berdasarkan User ID (Untuk halaman "Tiket Saya")
    public function index(Request $request)
    {
        $userId = $request->query('user_id');

        if(!$userId) {
            return response()->json(['success' => false, 'message' => 'User ID Wajib Ada'], 400);
        }

        // Ambil order milik user dan data event-nya
        $orders = Order::with('event')
                    ->where('user_id', $userId)
                    ->orderBy('created_at', 'desc')
                    ->get();

        return response()->json([
            'success' => true,
            'message' => 'List Tiket User',
            'data'    => $orders
        ]);
    }

    // 2. POST: Buat Pesanan Baru
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'event_id' => 'required|exists:events,id', // Event harus ada di tabel events
            'buyer_name' => 'required',
            'quantity' => 'required|integer|min:1',
            'total_price' => 'required|numeric'
        ]);

        $order = Order::create([
            'user_id'     => $request->user_id,
            'event_id'    => $request->event_id,
            'buyer_name'  => $request->buyer_name,
            'buyer_email' => $request->buyer_email ?? '-', 
            'quantity'    => $request->quantity,
            'total_price' => $request->total_price,
            'status'      => 'paid'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Order Berhasil Dibuat!',
            'data'    => $order
        ], 201);
    }
}