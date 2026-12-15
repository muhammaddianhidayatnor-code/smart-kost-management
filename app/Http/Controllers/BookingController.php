<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with(['room', 'tenant'])->latest('start_date')->get();

        return view('bookings.index', compact('bookings'));
    }

    public function create()
    {
        return $this->form(new Booking());
    }

    public function edit(Booking $booking)
    {
        return $this->form($booking);
    }

    public function store(Request $request)
    {
        $booking = Booking::create($this->validated($request));
        $this->syncRoom($booking->room_id);

        return redirect()->route('booking.index')->with('status', 'Booking berhasil disimpan.');
    }

    public function update(Request $request, Booking $booking)
    {
        $kamarLama = $booking->room_id;
        $booking->update($this->validated($request, $booking));
        $this->syncRoom($kamarLama);
        $this->syncRoom($booking->room_id);

        return redirect()->route('booking.index')->with('status', 'Booking berhasil diubah.');
    }

    public function destroy(Booking $booking)
    {
        $booking->delete();
        $this->syncRoom($booking->room_id);

        return redirect()->route('booking.index')->with('status', 'Booking berhasil dihapus.');
    }

    private function form(Booking $booking)
    {
        return view('bookings.form', [
            'booking' => $booking,
            'rooms' => Room::orderBy('room_number')->get(),
            'tenants' => Tenant::orderBy('name')->get(),
        ]);
    }

    private function validated(Request $request, ?Booking $booking = null): array
    {
        $data = $request->validate([
            'room_id' => ['required', 'exists:rooms,id'],
            'tenant_id' => ['required', 'exists:tenants,id'],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'status' => ['required', Rule::in(['dipesan', 'aktif', 'selesai', 'batal'])],
        ]);

        $bentrok = in_array($data['status'], ['dipesan', 'aktif'])
            && Booking::where('room_id', $data['room_id'])
                ->whereIn('status', ['dipesan', 'aktif'])
                ->when($booking, fn ($q) => $q->whereKeyNot($booking->id))
                ->exists();

        if ($bentrok) {
            throw ValidationException::withMessages(['room_id' => 'Kamar ini sudah dipesan atau sedang ditempati.']);
        }

        return $data;
    }

    // Status kamar mengikuti kontrak yang aktif
    private function syncRoom(int $roomId): void
    {
        $terisi = Booking::where('room_id', $roomId)->where('status', 'aktif')->exists();

        Room::whereKey($roomId)->update(['status' => $terisi ? 'terisi' : 'tersedia']);
    }
}