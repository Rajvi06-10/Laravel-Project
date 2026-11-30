@extends('layouts.app')

@section('title', 'All Bookings - Computer Lab Booking')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Computer Lab Bookings</h1>
            <p class="page-subtitle">Manage and track all computer lab reservation requests</p>
        </div>
        <a href="{{ route('bookings.create') }}" class="btn btn-primary">+ New Booking</a>
    </div>

    {{-- Filters --}}
    <form method="GET" action="{{ route('bookings.index') }}" class="filters-bar">
        <div class="filter-item">
            <label for="search">Search</label>
            <input type="text" id="search" name="search" value="{{ $search ?? '' }}" placeholder="Name, ID, or PC">
        </div>
        <div class="filter-item">
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="">All Statuses</option>
                @foreach($statusOptions as $value => $label)
                    <option value="{{ $value }}" {{ ($selectedStatus ?? '') === $value ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="filter-item">
            <label for="lab">Lab</label>
            <select id="lab" name="lab">
                <option value="">All Labs</option>
                @foreach($labNames as $lab)
                    <option value="{{ $lab }}" {{ ($selectedLab ?? '') === $lab ? 'selected' : '' }}>{{ $lab }}</option>
                @endforeach
            </select>
        </div>
        <div class="filter-actions">
            <button type="submit" class="btn btn-primary btn-sm">Filter</button>
            <a href="{{ route('bookings.index') }}" class="btn btn-secondary btn-sm">Clear</a>
        </div>
    </form>

    {{-- Bookings Table --}}
    <div class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Lab</th>
                        <th>Computer</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Purpose</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bookings as $booking)
                        <tr>
                            <td>
                                <strong>{{ $booking->student_name }}</strong><br>
                                <span style="font-size: 0.82rem; color: var(--text-muted);">{{ $booking->student_id }}</span>
                            </td>
                            <td>{{ $booking->lab_name }}</td>
                            <td>{{ $booking->computer_number }}</td>
                            <td>{{ $booking->booking_date->format('M j, Y') }}</td>
                            <td>{{ $booking->start_time->format('H:i') }} &ndash; {{ $booking->end_time->format('H:i') }}</td>
                            <td>
                                <span title="{{ $booking->purpose }}">
                                    {{ \Illuminate\Support\Str::limit($booking->purpose, 40) }}
                                </span>
                            </td>
                            <td>
                                <span class="badge badge-{{ $booking->status }}">{{ $statusOptions[$booking->status] ?? ucfirst($booking->status) }}</span>
                            </td>
                            <td>
                                <div class="table-actions">
                                    <a href="{{ route('bookings.show', $booking) }}" class="action-link view" title="View">&#128065;</a>
                                    <a href="{{ route('bookings.edit', $booking) }}" class="action-link edit" title="Edit">&#9998;</a>
                                    <form action="{{ route('bookings.destroy', $booking) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete this booking for {{ e($booking->student_name) }}? This cannot be undone.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="action-link delete" title="Delete" style="border:none;cursor:pointer;font-size:0.9rem;background:transparent;padding:0;">&#128465;</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">
                                <div class="empty-state">
                                    <div class="icon">&#128466;</div>
                                    <p>No bookings found.</p>
                                    <p style="font-size: 0.9rem;">Try adjusting your filters or create a new booking.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Pagination --}}
    <div class="pagination">
        {{ $bookings->links() }}
    </div>
    <div class="pagination-info">
        Showing {{ $bookings->firstItem() ?? 0 }} to {{ $bookings->lastItem() ?? 0 }} of {{ $bookings->total() }} bookings
    </div>
@endsection
