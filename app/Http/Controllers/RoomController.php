<?php

namespace App\Http\Controllers;

use App\Models\Kost;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RoomController extends Controller
{
    public function index()
    {
        $rooms = Room::orderBy('room_number')->get();

        return view('rooms.index', compact('rooms'));
    }

    public function create()
    {
        if (! Kost::exists()) {
            return redirect()->route('kost.edit')->with('status', 'Isi dan simpan data kos terlebih dahulu.');
        }

        return view('rooms.form', ['room' => new Room()]);
    }

    public function store(Request $request)
    {
        $kost = Kost::firstOrFail();
        $kost->rooms()->create($this->validated($request, $kost));

        return redirect()->route('rooms.index')->with('status', 'Kamar berhasil ditambahkan.');
    }

    public function edit(Room $room)
    {
        return view('rooms.form', compact('room'));
    }

    public function update(Request $request, Room $room)
    {
        $room->update($this->validated($request, $room->kost, $room));

        return redirect()->route('rooms.index')->with('status', 'Kamar berhasil diubah.');
    }

    public function destroy(Room $room)
    {
        $room->delete();

        return redirect()->route('rooms.index')->with('status', 'Kamar berhasil dihapus.');
    }

    private function validated(Request $request, Kost $kost, ?Room $room = null): array
    {
        return $request->validate([
            'room_number' => ['required', 'string', 'max:20',
                Rule::unique('rooms')->where('kost_id', $kost->id)->ignore($room?->id)],
            'price' => ['required', 'integer', 'min:0', 'max:100000000'],
            'facilities' => ['nullable', 'string', 'max:1000'],
            'status' => ['required', Rule::in(['tersedia', 'terisi'])],
        ]);
    }
}