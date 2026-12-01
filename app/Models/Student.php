<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'name',
        'student_number',
        'class_name',
        'rayon',
    ];

    /**
     * Get the user that owns the student profile.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the progress records for the student.
     *
     * @return HasMany<StudentProgress, $this>
     */
    public function progress(): HasMany
    {
        return $this->hasMany(StudentProgress::class);
    }

    /**
     * Alias for progress records.
     *
     * @return HasMany<StudentProgress, $this>
     */
    public function studentProgress(): HasMany
    {
        return $this->progress();
    }

    /**
     * Alias for progress records.
     *
     * @return HasMany<StudentProgress, $this>
     */
    public function progressRecords(): HasMany
    {
        return $this->progress();
    }

    /**
     * Alias for progress records.
     *
     * @return HasMany<StudentProgress, $this>
     */
    public function studentProgresses(): HasMany
    {
        return $this->progress();
    }

    /**
     * Alias for progress records.
     *
     * @return HasMany<StudentProgress, $this>
     */
    public function progresses(): HasMany
    {
        return $this->progress();
    }

    /**
     * Alias for progress records.
     *
     * @return HasMany<StudentProgress, $this>
     */
    public function counselingProgress(): HasMany
    {
        return $this->progress();
    }

    /**
     * Alias for progress records.
     *
     * @return HasMany<StudentProgress, $this>
     */
    public function counselingProgresses(): HasMany
    {
        return $this->progress();
    }

    /**
     * Alias for progress records.
     *
     * @return HasMany<StudentProgress, $this>
     */
    public function progressTimeline(): HasMany
    {
        return $this->progress();
    }
}
