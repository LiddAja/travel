<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with('package')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('bookings.index', compact('bookings'));
    }

    public function create(Package $package)
    {
        abort_if(!$package->is_active, 404);
        abort_if($package->seatTersedia() <= 0, 400, 'Kursi sudah penuh.');

        return view('bookings.create', compact('package'));
    }

    public function store(Request $request, Package $package)
    {
        $request->validate([
            'qty' => ['required', 'integer', 'min:1', 'max:' . $package->seatTersedia()],
        ]);

        $booking = Booking::create([
            'user_id'     => Auth::id(),
            'package_id'  => $package->id,
            'qty'         => $request->qty,
            'total_price' => $package->price * $request->qty,
            'status'      => 'pending',
        ]);

        return redirect()->route('bookings.show', $booking)
            ->with('success', 'Booking berhasil dibuat! Silakan selesaikan pembayaran.');
    }

    public function show(Booking $booking)
    {
        abort_if($booking->user_id !== Auth::id(), 403);
        $booking->load('package');
        return view('bookings.show', compact('booking'));
    }

    public function uploadBukti(Request $request, Booking $booking)
    {
        abort_if($booking->user_id !== Auth::id(), 403);
        abort_if($booking->status !== 'pending', 400, 'Status booking tidak valid.');

        $request->validate([
            'bukti_pembayaran' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $path = $request->file('bukti_pembayaran')->store('bukti', 'public');

        $booking->update([
            'bukti_pembayaran' => $path,
            'status'           => 'dibayar',
        ]);

        return back()->with('success', 'Bukti pembayaran berhasil diunggah.');
    }
}
