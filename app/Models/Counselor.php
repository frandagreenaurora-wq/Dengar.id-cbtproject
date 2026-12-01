<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Counselor extends Model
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
        'nip',
        'employee_number',
    ];

    /**
     * Get the user that owns the counselor profile.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the follow ups assigned to the counselor.
     *
     * @return HasMany<FollowUp, $this>
     */
    public function followUps(): HasMany
    {
        return $this->hasMany(FollowUp::class);
    }

    /**
     * Get the progress records authored by the counselor.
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
}
