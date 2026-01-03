<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order; 
use App\Models\Event;

class TicketValidationController extends Controller
{
    public function check($id)
    {
        // Cari order berdasarkan ID
        $order = Order::with('event')->find($id);

        if ($order) {
            // Jika tiket ditemukan
            return view('ticket_valid', ['order' => $order, 'status' => 'valid']);
        } else {
            // Jika tiket palsu / tidak ada
            return view('ticket_valid', ['status' => 'invalid']);
        }
    }
}