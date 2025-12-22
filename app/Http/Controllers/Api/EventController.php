<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event;
use Carbon\Carbon;

class EventController extends Controller
{
    // GET: Ambil Semua Event (Bisa Search + Cek Favorit)
    public function index(Request $request)
    {
        $query = Event::query();

        // Pencarian (Search)
        if ($request->has('search')) {
            $search = $request->search;
            $query->where('title', 'LIKE', "%{$search}%")
                  ->orWhere('location', 'LIKE', "%{$search}%");
        }

        $events = $query->orderBy('created_at', 'desc')->get();

        if ($request->has('user_id')) {
            $userId = $request->user_id;
            
            foreach ($events as $event) {
                $isFavorited = \App\Models\Favorite::where('user_id', $userId)
                                    ->where('event_id', $event->id)
                                    ->exists();
                $event->is_favorited = $isFavorited; 
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Daftar Data Event',
            'data'    => $events
        ], 200);
    }

    // POST: Tambah Event Baru
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'date' => 'required',
            'price' => 'required|numeric',
        ]);

        $event = Event::create([
            'title'       => $request->title,
            'description' => $request->description,
            'date'        => Carbon::createFromFormat('d-m-Y', $request->date)->format('Y-m-d'),
            'location'    => $request->location,
            'price'       => $request->price,
            'image_url'   => $request->image_url, 
            'latitude'    => $request->latitude,
            'longitude'   => $request->longitude,
        ]);

        if($event) {
            return response()->json([
                'success' => true,
                'message' => 'Event Berhasil Disimpan!',
                'data'    => $event
            ], 201);
        }

        return response()->json([
            'success' => false,
            'message' => 'Event Gagal Disimpan!',
        ], 409);
    }

    // PUT: Update Event
    public function update(Request $request, $id)
    {
        $event = Event::find($id);

        if($event) {
            $event->update([
                'title'       => $request->title,
                'description' => $request->description,
                'date'        => Carbon::createFromFormat('d-m-Y', $request->date)->format('Y-m-d'),
                'location'    => $request->location,
                'price'       => $request->price,
                'image_url'   => $request->image_url,
                'latitude'    => $request->latitude,
                'longitude'   => $request->longitude,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Event Berhasil Diupdate!',
                'data'    => $event
            ], 200);
        }

        return response()->json([
            'success' => false,
            'message' => 'Event Tidak Ditemukan!',
        ], 404);
    }

    // DELETE: Hapus Event
    public function destroy($id)
    {
        $event = Event::find($id);

        if($event) {
            $event->delete();
            return response()->json([
                'success' => true,
                'message' => 'Event Berhasil Dihapus!',
            ], 200);
        }

        return response()->json([
            'success' => false,
            'message' => 'Event Tidak Ditemukan!',
        ], 404);
    }
}