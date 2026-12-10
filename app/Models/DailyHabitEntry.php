<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DailyHabitEntry extends Model
{
    use HasFactory;

    protected $fillable = [
        'daily_report_id',
        'habit_id',
        'is_completed',
        'activity_time',
        'notes',
        'evidence',
        'recorded_at',
    ];

    protected function casts(): array
    {
        return [
            'is_completed' => 'boolean',
            'recorded_at' => 'datetime',
        ];
    }

    public function report()
    {
        return $this->belongsTo(
            DailyReport::class,
            'daily_report_id'
        );
    }

    public function habit()
    {
        return $this->belongsTo(
            Habit::class,
            'habit_id'
        );
    }
}
