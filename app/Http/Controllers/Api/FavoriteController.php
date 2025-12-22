<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Favorite;
use App\Models\Event; 

class FavoriteController extends Controller
{
    // Toggle Favorite (Like / Unlike)
    public function toggle(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'event_id' => 'required'
        ]);

        // Cek apakah sudah pernah like
        $existing = Favorite::where('user_id', $request->user_id)
                            ->where('event_id', $request->event_id)
                            ->first();

        if ($existing) {
            $existing->delete();
            return response()->json(['success' => true, 'message' => 'Dihapus dari favorit', 'is_favorited' => false]);
        } else {
            Favorite::create([
                'user_id' => $request->user_id,
                'event_id' => $request->event_id
            ]);
            return response()->json(['success' => true, 'message' => 'Ditambah ke favorit', 'is_favorited' => true]);
        }
    }

    // List Event yang Disukai User
    public function index(Request $request)
    {
        $userId = $request->query('user_id');
        
        // Ambil ID event yang disukai user
        $eventIds = Favorite::where('user_id', $userId)->pluck('event_id');
        
        // Ambil data event lengkap berdasarkan ID 
        $events = Event::whereIn('id', $eventIds)->get();

        return response()->json([
            'success' => true,
            'data' => $events
        ]);
    }
}