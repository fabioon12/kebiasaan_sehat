<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DailyReport extends Model
{
        use HasFactory;

    protected $fillable = [
        'student_id',
        'report_date',
        'status',
        'general_notes',
        'submitted_at',
    ];

    protected function casts(): array
    {
        return [
            'report_date' => 'date',
            'submitted_at' => 'datetime',
        ];
    }

    // Pemilik laporan
    public function student()
    {
        return $this->belongsTo(
            User::class,
            'student_id'
        );
    }

    // Detail 7 kebiasaan
    public function entries()
    {
        return $this->hasMany(
            DailyHabitEntry::class,
            'daily_report_id'
        );
    }

    // Evaluasi dari guru
    public function review()
    {
        return $this->hasOne(
            TeacherReview::class,
            'daily_report_id'
        );
    }
}
