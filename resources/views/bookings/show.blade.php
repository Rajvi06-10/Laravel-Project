@extends('layouts.app')

@section('title', 'Booking Details — Computer Lab Booking')

@section('content')

<a href="{{ route('bookings.index') }}" class="back">&#8592; Back to Bookings</a>

<div class="page-head">
    <div>
        <h1>Booking Details</h1>
        <p class="subtitle">
            {{ $booking->student_name }} &middot; {{ $booking->booking_date->format('d M Y') }}
        </p>
    </div>
    <div style="display:flex;gap:10px;flex-wrap:wrap">
        <a href="{{ route('bookings.edit', $booking) }}" class="btn btn-teal">&#9998; Edit</a>
        <form method="POST" action="{{ route('bookings.destroy', $booking) }}" style="margin:0"
              onsubmit="return confirm('Delete this booking for {{ e($booking->student_name) }}?')">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-danger">&#128465; Delete</button>
        </form>
    </div>
</div>

{{-- Status banner --}}
<div style="background:var(--white);border:1px solid var(--grey-200);border-radius:var(--radius);
            padding:16px 22px;margin-bottom:20px;display:flex;align-items:center;gap:14px;
            box-shadow:var(--shadow-sm)">
    <div style="font-size:1.6rem">&#128187;</div>
    <div>
        <div style="font-size:1.05rem;font-weight:700;color:var(--navy)">
            {{ $booking->lab_name }} — {{ $booking->computer_number }}
        </div>
        <div style="margin-top:4px;font-size:.85rem;color:var(--text-muted)">
            {{ $booking->booking_date->format('l, d F Y') }}
            &nbsp;&#183;&nbsp;
            {{ $booking->start_time->format('H:i') }} – {{ $booking->end_time->format('H:i') }}
        </div>
    </div>
    <div style="margin-left:auto">
        <span class="badge badge-{{ $booking->status }}" style="font-size:.85rem;padding:6px 16px">
            {{ $statusOptions[$booking->status] ?? ucfirst($booking->status) }}
        </span>
    </div>
</div>

<div class="card">
    <div class="card-head">
        <div class="card-icon">&#128203;</div>
        <h2>Reservation Information</h2>
    </div>
    <div class="card-body" style="padding:0 22px">
        <div class="detail-grid">
            <div class="detail-cell">
                <div class="dc-label">Student Name</div>
                <div class="dc-val">{{ $booking->student_name }}</div>
            </div>
            <div class="detail-cell">
                <div class="dc-label">Student ID</div>
                <div class="dc-val">{{ $booking->student_id }}</div>
            </div>
            <div class="detail-cell">
                <div class="dc-label">Computer Lab</div>
                <div class="dc-val">{{ $booking->lab_name }}</div>
            </div>
            <div class="detail-cell">
                <div class="dc-label">Computer Number</div>
                <div class="dc-val">{{ $booking->computer_number }}</div>
            </div>
            <div class="detail-cell">
                <div class="dc-label">Booking Date</div>
                <div class="dc-val">{{ $booking->booking_date->format('l, d F Y') }}</div>
            </div>
            <div class="detail-cell">
                <div class="dc-label">Time Slot</div>
                <div class="dc-val">
                    {{ $booking->start_time->format('H:i') }} – {{ $booking->end_time->format('H:i') }}
                </div>
            </div>
            <div class="detail-cell">
                <div class="dc-label">Status</div>
                <div class="dc-val">
                    <span class="badge badge-{{ $booking->status }}">
                        {{ $statusOptions[$booking->status] ?? ucfirst($booking->status) }}
                    </span>
                </div>
            </div>
            <div class="detail-cell">
                <div class="dc-label">Created</div>
                <div class="dc-val">{{ $booking->created_at->format('d M Y, g:i A') }}</div>
            </div>
            <div class="detail-cell span2">
                <div class="dc-label">Purpose</div>
                <div class="dc-val">{{ $booking->purpose }}</div>
            </div>
            <div class="detail-cell span2" style="border-bottom:none">
                <div class="dc-label">Notes</div>
                <div class="dc-val" style="color:{{ $booking->notes ? 'var(--text)' : 'var(--text-muted)' }}">
                    {{ $booking->notes ?: 'No additional notes.' }}
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
