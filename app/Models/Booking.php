<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    /** @use HasFactory<\Database\Factories\BookingFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'student_name',
        'student_id',
        'booker_type',
        'lab_name',
        'computer_number',
        'booking_date',
        'start_time',
        'end_time',
        'purpose',
        'status',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'booking_date' => 'date',
            'start_time' => 'datetime:H:i',
            'end_time' => 'datetime:H:i',
        ];
    }

    /**
     * Scope a query to filter by status.
     */
    public function scopeStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Get the available lab names.
     */
    public static function labNames(): array
    {
        return [
            'Lab A - General Computing',
            'Lab B - Programming',
            'Lab C - Networking',
            'Lab D - Multimedia & Graphics',
            'Lab E - Database & Research',
        ];
    }

    /**
     * Get the available status options.
     */
    public static function statusOptions(): array
    {
        return [
            'pending' => 'Pending',
            'approved' => 'Approved',
            'rejected' => 'Rejected',
            'completed' => 'Completed',
        ];
    }
}
