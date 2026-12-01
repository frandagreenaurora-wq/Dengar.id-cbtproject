<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentProgress extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'student_id',
        'counselor_id',
        'follow_up_id',
        'title',
        'date',
        'session_date',
        'notes',
        'status',
        'progress_status',
        'next_schedule_date',
        'next_schedule',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date' => 'date',
            'session_date' => 'date',
            'next_schedule_date' => 'date',
        ];
    }

    /**
     * Get the student that owns the progress record.
     *
     * @return BelongsTo<Student, $this>
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Get the counselor that authored the progress record.
     *
     * @return BelongsTo<Counselor, $this>
     */
    public function counselor(): BelongsTo
    {
        return $this->belongsTo(Counselor::class);
    }

    public function followUp(): BelongsTo
    {
        return $this->belongsTo(FollowUp::class);
    }
}
