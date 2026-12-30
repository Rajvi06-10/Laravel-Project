@extends('layouts.app')

@section('title', 'Edit Booking — Computer Lab Booking')

@section('content')

<a href="{{ route('bookings.show', $booking) }}" class="back">&#8592; Back to Details</a>

<div class="page-head">
    <div>
        <h1>Edit Booking</h1>
        <p class="subtitle">Update reservation for {{ $booking->student_name }}</p>
    </div>
</div>

<div class="card">
    <div class="card-head">
        <div class="card-icon">&#9998;</div>
        <h2>Booking Details</h2>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('bookings.update', $booking) }}">
            @csrf
            @method('PUT')

            <div class="form-grid" style="margin-bottom:20px">
                <div class="form-group">
                    <label for="booker_type">Booker Type <span class="req">*</span></label>
                    <select id="booker_type" name="booker_type" class="form-control" required>
                        <option value="">— Select type —</option>
                        <option value="Student" {{ old('booker_type', $booking->booker_type) === 'Student' ? 'selected' : '' }}>Student</option>
                        <option value="Faculty" {{ old('booker_type', $booking->booker_type) === 'Faculty' ? 'selected' : '' }}>Faculty</option>
                    </select>
                    @error('booker_type')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label for="student_id">ID / Staff No. <span class="req">*</span></label>
                    <input type="text" id="student_id" name="student_id"
                           class="form-control"
                           value="{{ old('student_id', $booking->student_id) }}" required>
                    @error('student_id')<div class="form-error">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="form-grid" style="margin-bottom:20px">
                <div class="form-group">
                    <label for="student_name">Full Name <span class="req">*</span></label>
                    <input type="text" id="student_name" name="student_name"
                           class="form-control"
                           value="{{ old('student_name', $booking->student_name) }}" required>
                    @error('student_name')<div class="form-error">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="form-grid" style="margin-bottom:20px">
                <div class="form-group">
                    <label for="lab_name">Computer Lab <span class="req">*</span></label>
                    <select id="lab_name" name="lab_name" class="form-control" required>
                        <option value="">— Select a lab —</option>
                        @foreach($labNames as $lab)
                            <option value="{{ $lab }}"
                                {{ old('lab_name', $booking->lab_name) === $lab ? 'selected' : '' }}>
                                {{ $lab }}
                            </option>
                        @endforeach
                    </select>
                    @error('lab_name')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label for="computer_number">Computer Number <span class="req">*</span></label>
                    <input type="text" id="computer_number" name="computer_number"
                           class="form-control"
                           value="{{ old('computer_number', $booking->computer_number) }}" required>
                    @error('computer_number')<div class="form-error">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="form-grid" style="margin-bottom:20px">
                <div class="form-group">
                    <label for="booking_date">Booking Date <span class="req">*</span></label>
                    <input type="date" id="booking_date" name="booking_date"
                           class="form-control"
                           value="{{ old('booking_date', $booking->booking_date->format('Y-m-d')) }}" required>
                    @error('booking_date')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label for="status">Status <span class="req">*</span></label>
                    <select id="status" name="status" class="form-control" required>
                        @foreach($statusOptions as $val => $label)
                            <option value="{{ $val }}"
                                {{ old('status', $booking->status) === $val ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    @error('status')<div class="form-error">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="form-grid" style="margin-bottom:20px">
                <div class="form-group">
                    <label for="start_time">Start Time <span class="req">*</span></label>
                    <input type="time" id="start_time" name="start_time"
                           class="form-control"
                           value="{{ old('start_time', $booking->start_time->format('H:i')) }}" required>
                    @error('start_time')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label for="end_time">End Time <span class="req">*</span></label>
                    <input type="time" id="end_time" name="end_time"
                           class="form-control"
                           value="{{ old('end_time', $booking->end_time->format('H:i')) }}" required>
                    @error('end_time')<div class="form-error">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="form-group" style="margin-bottom:20px">
                <label for="purpose">Purpose <span class="req">*</span></label>
                <textarea id="purpose" name="purpose" class="form-control"
                          required>{{ old('purpose', $booking->purpose) }}</textarea>
                @error('purpose')<div class="form-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group" style="margin-bottom:24px">
                <label for="notes">Notes <span style="font-weight:400;color:var(--text-muted)">(optional)</span></label>
                <textarea id="notes" name="notes"
                          class="form-control">{{ old('notes', $booking->notes) }}</textarea>
                @error('notes')<div class="form-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-mint">&#10003; Update Booking</button>
                <a href="{{ route('bookings.show', $booking) }}" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>

@endsection
