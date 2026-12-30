<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    /**
     * Display a listing of the bookings with optional filtering.
     */
    public function index(Request $request)
    {
        $query = Booking::query();

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by lab
        if ($request->filled('lab')) {
            $query->where('lab_name', $request->lab);
        }

        // Filter by booker type
        if ($request->filled('type')) {
            $query->where('booker_type', $request->type);
        }

        // Search by name, ID or PC
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('student_name', 'like', "%{$search}%")
                    ->orWhere('student_id', 'like', "%{$search}%")
                    ->orWhere('computer_number', 'like', "%{$search}%");
            });
        }

        $bookings = $query->orderBy('booking_date', 'desc')
            ->orderBy('start_time', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('bookings.index', [
            'bookings' => $bookings,
            'statusOptions' => Booking::statusOptions(),
            'labNames' => Booking::labNames(),
            'selectedStatus' => $request->status,
            'selectedLab' => $request->lab,
            'search' => $request->search,
        ]);
    }

    /**
     * Show the form for creating a new booking.
     */
    public function create()
    {
        return view('bookings.create', [
            'labNames' => Booking::labNames(),
            'statusOptions' => Booking::statusOptions(),
        ]);
    }

    /**
     * Store a newly created booking in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_name' => ['required', 'string', 'max:100'],
            'student_id'   => ['required', 'string', 'max:30'],
            'booker_type'  => ['required', 'in:Student,Faculty'],
            'lab_name'     => ['required', 'string'],
            'computer_number' => ['required', 'string', 'max:20'],
            'booking_date' => ['required', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'purpose' => ['required', 'string', 'max:500'],
            'status' => ['required', 'string', 'in:pending,approved,rejected,completed'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        Booking::create($validated);

        return redirect()
            ->route('bookings.index')
            ->with('success', 'Booking created successfully.');
    }

    /**
     * Display the specified booking.
     */
    public function show(Booking $booking)
    {
        return view('bookings.show', [
            'booking' => $booking,
            'statusOptions' => Booking::statusOptions(),
        ]);
    }

    /**
     * Show the form for editing the specified booking.
     */
    public function edit(Booking $booking)
    {
        return view('bookings.edit', [
            'booking' => $booking,
            'labNames' => Booking::labNames(),
            'statusOptions' => Booking::statusOptions(),
        ]);
    }

    /**
     * Update the specified booking in storage.
     */
    public function update(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'student_name' => ['required', 'string', 'max:100'],
            'student_id'   => ['required', 'string', 'max:30'],
            'booker_type'  => ['required', 'in:Student,Faculty'],
            'lab_name'     => ['required', 'string'],
            'computer_number' => ['required', 'string', 'max:20'],
            'booking_date' => ['required', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'purpose' => ['required', 'string', 'max:500'],
            'status' => ['required', 'string', 'in:pending,approved,rejected,completed'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $booking->update($validated);

        return redirect()
            ->route('bookings.index')
            ->with('success', 'Booking updated successfully.');
    }

    /**
     * Remove the specified booking from storage.
     */
    public function destroy(Booking $booking)
    {
        $booking->delete();

        return redirect()
            ->route('bookings.index')
            ->with('success', 'Booking deleted successfully.');
    }
}
