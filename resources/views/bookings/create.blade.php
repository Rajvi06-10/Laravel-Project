@extends('layouts.app')

@section('title', 'New Booking - Computer Lab Booking')

@section('content')
    <a href="{{ route('bookings.index') }}" class="back-link">&larr; Back to Bookings</a>

    <div class="page-header">
        <div>
            <h1 class="page-title">New Booking</h1>
            <p class="page-subtitle">Create a new computer lab reservation request</p>
        </div>
    </div>

    <div class="card">
        <div class="card-header">Booking Details</div>
        <div class="card-body">
            <form action="{{ route('bookings.store') }}" method="POST">
                @csrf

                <div class="form-row">
                    <div class="form-group">
                        <label for="student_name">Student Name <span class="required">*</span></label>
                        <input type="text" id="student_name" name="student_name" class="form-control" value="{{ old('student_name') }}" required>
                        @error('student_name') <div class="form-error">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group">
                        <label for="student_id">Student ID <span class="required">*</span></label>
                        <input type="text" id="student_id" name="student_id" class="form-control" value="{{ old('student_id') }}" required placeholder="e.g. STU-10231">
                        @error('student_id') <div class="form-error">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="lab_name">Computer Lab <span class="required">*</span></label>
                        <select id="lab_name" name="lab_name" class="form-control" required>
                            <option value="">Select a lab</option>
                            @foreach($labNames as $lab)
                                <option value="{{ $lab }}" {{ old('lab_name') === $lab ? 'selected' : '' }}>{{ $lab }}</option>
                            @endforeach
                        </select>
                        @error('lab_name') <div class="form-error">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group">
                        <label for="computer_number">Computer Number <span class="required">*</span></label>
                        <input type="text" id="computer_number" name="computer_number" class="form-control" value="{{ old('computer_number') }}" required placeholder="e.g. PC-12">
                        @error('computer_number') <div class="form-error">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="booking_date">Booking Date <span class="required">*</span></label>
                        <input type="date" id="booking_date" name="booking_date" class="form-control" value="{{ old('booking_date') }}" required>
                        @error('booking_date') <div class="form-error">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group">
                        <label for="status">Status <span class="required">*</span></label>
                        <select id="status" name="status" class="form-control" required>
                            @foreach($statusOptions as $value => $label)
                                <option value="{{ $value }}" {{ old('status', 'pending') === $value ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('status') <div class="form-error">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="start_time">Start Time <span class="required">*</span></label>
                        <input type="time" id="start_time" name="start_time" class="form-control" value="{{ old('start_time') }}" required>
                        @error('start_time') <div class="form-error">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group">
                        <label for="end_time">End Time <span class="required">*</span></label>
                        <input type="time" id="end_time" name="end_time" class="form-control" value="{{ old('end_time') }}" required>
                        @error('end_time') <div class="form-error">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="purpose">Purpose <span class="required">*</span></label>
                    <textarea id="purpose" name="purpose" class="form-control" required placeholder="Describe what the computer lab will be used for...">{{ old('purpose') }}</textarea>
                    @error('purpose') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="notes">Notes <span style="font-weight: normal; color: var(--text-muted);">(optional)</span></label>
                    <textarea id="notes" name="notes" class="form-control" placeholder="Any additional notes...">{{ old('notes') }}</textarea>
                    @error('notes') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Create Booking</button>
                    <a href="{{ route('bookings.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
