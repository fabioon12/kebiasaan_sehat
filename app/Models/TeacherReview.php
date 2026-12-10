<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TeacherReview extends Model
{
    use HasFactory;

    protected $fillable = [
        'daily_report_id',
        'teacher_id',
        'feedback',
        'evaluation',
        'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'reviewed_at' => 'datetime',
        ];
    }

    public function dailyReport()
    {
        return $this->belongsTo(
            DailyReport::class,
            'daily_report_id'
        );
    }

    public function teacher()
    {
        return $this->belongsTo(
            User::class,
            'teacher_id'
        );
    }

}
