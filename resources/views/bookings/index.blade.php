@extends('layouts.app')

@section('title', 'Bookings — Computer Lab Booking')

@section('content')

{{-- Stats row --}}
@php
    $pending   = \App\Models\Booking::where('status','pending')->count();
    $approved  = \App\Models\Booking::where('status','approved')->count();
    $completed = \App\Models\Booking::where('status','completed')->count();
@endphp

<div class="stats-row">
    <div class="stat-card">
        <div class="stat-icon navy">&#128202;</div>
        <div class="stat-info">
            <div class="stat-num">{{ \App\Models\Booking::count() }}</div>
            <div class="stat-label">Total Bookings</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon warn">&#9203;</div>
        <div class="stat-info">
            <div class="stat-num">{{ $pending }}</div>
            <div class="stat-label">Pending</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon mint">&#10003;</div>
        <div class="stat-info">
            <div class="stat-num">{{ $approved }}</div>
            <div class="stat-label">Approved</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon teal">&#127891;</div>
        <div class="stat-info">
            <div class="stat-num">{{ $completed }}</div>
            <div class="stat-label">Completed</div>
        </div>
    </div>
</div>

{{-- Filter bar --}}
<form method="GET" action="{{ route('bookings.index') }}" class="filter-bar">
    <div class="filter-group">
        <label>Search</label>
        <input type="text" name="search" value="{{ $search ?? '' }}"
               placeholder="Name, ID, or PC…">
    </div>
    <div class="filter-group">
        <label>Status</label>
        <select name="status">
            <option value="">All Statuses</option>
            @foreach($statusOptions as $val => $lbl)
                <option value="{{ $val }}" {{ ($selectedStatus ?? '') === $val ? 'selected' : '' }}>
                    {{ $lbl }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="filter-group">
        <label>Lab</label>
        <select name="lab">
            <option value="">All Labs</option>
            @foreach($labNames as $lab)
                <option value="{{ $lab }}" {{ ($selectedLab ?? '') === $lab ? 'selected' : '' }}>
                    {{ $lab }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="filter-group">
        <label>Type</label>
        <select name="type">
            <option value="">All Types</option>
            <option value="Student"  {{ (request('type') === 'Student')  ? 'selected' : '' }}>Student</option>
            <option value="Faculty"  {{ (request('type') === 'Faculty')  ? 'selected' : '' }}>Faculty</option>
        </select>
    </div>
    <div class="filter-actions">
        <button type="submit" class="btn btn-teal btn-sm">&#128269; Filter</button>
        <a href="{{ route('bookings.index') }}" class="btn btn-clear btn-sm">&#10005; Clear</a>
    </div>
</form>

{{-- Table --}}
<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name / ID</th>
                    <th>Type</th>
                    <th>Lab &amp; PC</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Purpose</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $i => $b)
                    <tr>
                        <td style="color:#8aaac4;font-size:.82rem;">{{ $bookings->firstItem() + $i }}</td>
                        <td>
                            <div class="td-name">{{ $b->student_name }}</div>
                            <div class="td-sub">{{ $b->student_id }}</div>
                        </td>
                        <td>
                            <span class="badge {{ $b->booker_type === 'Faculty' ? 'badge-faculty' : 'badge-student' }}">
                                {{ $b->booker_type ?? 'Student' }}
                            </span>
                        </td>
                        <td>
                            <div style="font-weight:600;color:var(--teal-light)">{{ $b->computer_number }}</div>
                            <div class="td-sub">{{ Str::limit($b->lab_name, 26) }}</div>
                        </td>
                        <td style="white-space:nowrap">{{ $b->booking_date->format('d M Y') }}</td>
                        <td style="white-space:nowrap;font-size:.85rem;">
                            {{ $b->start_time->format('H:i') }} – {{ $b->end_time->format('H:i') }}
                        </td>
                        <td style="max-width:160px">
                            <span title="{{ $b->purpose }}">{{ Str::limit($b->purpose, 38) }}</span>
                        </td>
                        <td>
                            <span class="badge badge-{{ $b->status }}">
                                {{ $statusOptions[$b->status] ?? ucfirst($b->status) }}
                            </span>
                        </td>
                        <td>
                            <div class="row-actions">
                                <a href="{{ route('bookings.show', $b) }}" class="act act-view" title="View">&#128065;</a>
                                <a href="{{ route('bookings.edit', $b) }}" class="act act-edit" title="Edit">&#9998;</a>
                                <form action="{{ route('bookings.destroy', $b) }}" method="POST" style="margin:0"
                                      onsubmit="return confirm('Delete booking for {{ e($b->student_name) }}?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="act act-del" title="Delete">&#128465;</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9">
                            <div class="empty">
                                <div class="empty-icon">&#128466;</div>
                                <p>No bookings found.</p>
                                <p style="font-size:.85rem">Try different filters or create a new booking.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Pagination --}}
{{ $bookings->links('vendor.pagination.custom') }}

@endsection
