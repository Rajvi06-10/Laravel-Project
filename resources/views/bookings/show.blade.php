@extends('layouts.app')

@section('title', 'Booking Details - Computer Lab Booking')

@section('content')
    <a href="{{ route('bookings.index') }}" class="back-link">&larr; Back to Bookings</a>

    <div class="page-header">
        <div>
            <h1 class="page-title">Booking Details</h1>
            <p class="page-subtitle">Reservation for {{ $booking->student_name }} &middot; {{ $booking->booking_date->format('M j, Y') }}</p>
        </div>
        <div style="display:flex; gap:10px; flex-wrap:wrap;">
            <a href="{{ route('bookings.edit', $booking) }}" class="btn btn-primary">Edit</a>
            <form action="{{ route('bookings.destroy', $booking) }}" method="POST" onsubmit="return confirm('Delete this booking for {{ e($booking->student_name) }}? This cannot be undone.');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Delete</button>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            {{ $booking->lab_name }} &middot; {{ $booking->computer_number }}
            <span class="badge badge-{{ $booking->status }}" style="margin-left: 10px;">
                {{ $statusOptions[$booking->status] ?? ucfirst($booking->status) }}
            </span>
        </div>
        <div class="card-body">
            <div class="detail-grid">
                <div class="detail-item">
                    <label>Student Name</label>
                    <div class="value">{{ $booking->student_name }}</div>
                </div>
                <div class="detail-item">
                    <label>Student ID</label>
                    <div class="value">{{ $booking->student_id }}</div>
                </div>
                <div class="detail-item">
                    <label>Computer Lab</label>
                    <div class="value">{{ $booking->lab_name }}</div>
                </div>
                <div class="detail-item">
                    <label>Computer Number</label>
                    <div class="value">{{ $booking->computer_number }}</div>
                </div>
                <div class="detail-item">
                    <label>Booking Date</label>
                    <div class="value">{{ $booking->booking_date->format('l, F j, Y') }}</div>
                </div>
                <div class="detail-item">
                    <label>Time Slot</label>
                    <div class="value">{{ $booking->start_time->format('H:i') }} &ndash; {{ $booking->end_time->format('H:i') }}</div>
                </div>
                <div class="detail-item">
                    <label>Status</label>
                    <div class="value">
                        <span class="badge badge-{{ $booking->status }}">{{ $statusOptions[$booking->status] ?? ucfirst($booking->status) }}</span>
                    </div>
                </div>
                <div class="detail-item">
                    <label>Created</label>
                    <div class="value">{{ $booking->created_at->format('M j, Y g:i A') }}</div>
                </div>
                <div class="detail-item full-width">
                    <label>Purpose</label>
                    <div class="value">{{ $booking->purpose }}</div>
                </div>
                <div class="detail-item full-width">
                    <label>Notes</label>
                    <div class="value">{{ $booking->notes ?: 'No additional notes.' }}</div>
                </div>
            </div>
        </div>
    </div>
@endsection
