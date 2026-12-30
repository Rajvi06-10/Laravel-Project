@extends('layouts.app')

@section('title', 'New Booking — Computer Lab Booking')

@section('content')

<a href="{{ route('bookings.index') }}" class="back">&#8592; Back to Bookings</a>

<div class="page-head">
    <div>
        <h1>New Booking</h1>
        <p class="subtitle">Fill in the details to create a new lab reservation</p>
    </div>
</div>

<div class="card">
    <div class="card-head">
        <div class="card-icon">&#128466;</div>
        <h2>Booking Details</h2>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('bookings.store') }}">
            @csrf

            <div class="form-grid" style="margin-bottom:20px">
                <div class="form-group">
                    <label for="booker_type">Booker Type <span class="req">*</span></label>
                    <select id="booker_type" name="booker_type" class="form-control" required>
                        <option value="">— Select type —</option>
                        <option value="Student" {{ old('booker_type') === 'Student' ? 'selected' : '' }}>Student</option>
                        <option value="Faculty" {{ old('booker_type') === 'Faculty' ? 'selected' : '' }}>Faculty</option>
                    </select>
                    @error('booker_type')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label for="student_id">ID / Staff No. <span class="req">*</span></label>
                    <input type="text" id="student_id" name="student_id"
                           class="form-control" value="{{ old('student_id') }}"
                           required placeholder="e.g. STU-10231 or FAC-002">
                    @error('student_id')<div class="form-error">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="form-grid" style="margin-bottom:20px">
                <div class="form-group">
                    <label for="student_name">Full Name <span class="req">*</span></label>
                    <input type="text" id="student_name" name="student_name"
                           class="form-control" value="{{ old('student_name') }}"
                           required placeholder="e.g. Aarav Sharma">
                    @error('student_name')<div class="form-error">{{ $message }}</div>@enderror
                </div>

            <div class="form-grid" style="margin-bottom:20px">
                <div class="form-group">
                    <label for="lab_name">Computer Lab <span class="req">*</span></label>
                    <select id="lab_name" name="lab_name" class="form-control" required>
                        <option value="">— Select a lab —</option>
                        @foreach($labNames as $lab)
                            <option value="{{ $lab }}" {{ old('lab_name') === $lab ? 'selected' : '' }}>
                                {{ $lab }}
                            </option>
                        @endforeach
                    </select>
                    @error('lab_name')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label for="computer_number">Computer Number <span class="req">*</span></label>
                    <input type="text" id="computer_number" name="computer_number"
                           class="form-control" value="{{ old('computer_number') }}"
                           required placeholder="e.g. PC-12">
                    @error('computer_number')<div class="form-error">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="form-grid" style="margin-bottom:20px">
                <div class="form-group">
                    <label for="booking_date">Booking Date <span class="req">*</span></label>
                    <input type="date" id="booking_date" name="booking_date"
                           class="form-control" value="{{ old('booking_date') }}" required>
                    @error('booking_date')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label for="status">Status <span class="req">*</span></label>
                    <select id="status" name="status" class="form-control" required>
                        @foreach($statusOptions as $val => $label)
                            <option value="{{ $val }}" {{ old('status', 'pending') === $val ? 'selected' : '' }}>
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
                           class="form-control" value="{{ old('start_time') }}" required>
                    @error('start_time')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label for="end_time">End Time <span class="req">*</span></label>
                    <input type="time" id="end_time" name="end_time"
                           class="form-control" value="{{ old('end_time') }}" required>
                    @error('end_time')<div class="form-error">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="form-group" style="margin-bottom:20px">
                <label for="purpose">Purpose <span class="req">*</span></label>
                <textarea id="purpose" name="purpose" class="form-control"
                          required placeholder="Describe the purpose of this booking…">{{ old('purpose') }}</textarea>
                @error('purpose')<div class="form-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group" style="margin-bottom:24px">
                <label for="notes">Notes <span style="font-weight:400;color:var(--text-muted)">(optional)</span></label>
                <textarea id="notes" name="notes" class="form-control"
                          placeholder="Any additional notes or requirements…">{{ old('notes') }}</textarea>
                @error('notes')<div class="form-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-mint">&#10003; Create Booking</button>
                <a href="{{ route('bookings.index') }}" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>

@endsection
