<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'username',
        'email',
        'password',
        'id_role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
    ];

    /**
     * The "updated at" timestamp column is no longer present.
     *
     * @var string|null
     */
    const UPDATED_AT = null;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    /**
     * Determine role from id_role column.
     */
    public function getRoleAttribute(): string
    {
        return match ((int) ($this->id_role ?? 3)) {
            1 => 'admin',
            2 => 'counselor',
            default => 'user',
        };
    }

    /**
     * Get the counselor profile associated with the user.
     *
     * @return HasOne<Counselor, $this>
     */
    public function counselor(): HasOne
    {
        return $this->hasOne(Counselor::class);
    }

    /**
     * Get the student profile associated with the user.
     *
     * @return HasOne<Student, $this>
     */
    public function student(): HasOne
    {
        return $this->hasOne(Student::class);
    }

    /**
     * Get the counseling progress records for the student user.
     *
     * @return HasManyThrough<StudentProgress, Student, $this>
     */
    public function progress(): HasManyThrough
    {
        return $this->hasManyThrough(StudentProgress::class, Student::class);
    }

    /**
     * Alias for progress records.
     *
     * @return HasManyThrough<StudentProgress, Student, $this>
     */
    public function studentProgress(): HasManyThrough
    {
        return $this->progress();
    }

    /**
     * Alias for progress records.
     *
     * @return HasManyThrough<StudentProgress, Student, $this>
     */
    public function progressRecords(): HasManyThrough
    {
        return $this->progress();
    }

    /**
     * Alias for progress records.
     *
     * @return HasManyThrough<StudentProgress, Student, $this>
     */
    public function progresses(): HasManyThrough
    {
        return $this->progress();
    }

    /**
     * Alias for progress records.
     *
     * @return HasManyThrough<StudentProgress, Student, $this>
     */
    public function counselingProgress(): HasManyThrough
    {
        return $this->progress();
    }

    /**
     * Alias for progress records.
     *
     * @return HasManyThrough<StudentProgress, Student, $this>
     */
    public function counselingProgresses(): HasManyThrough
    {
        return $this->progress();
    }

    /**
     * Alias for progress records.
     *
     * @return HasManyThrough<StudentProgress, Student, $this>
     */
    public function progressTimeline(): HasManyThrough
    {
        return $this->progress();
    }

    /**
     * Get the stories created by the user.
     *
     * @return HasMany<Story, $this>
     */
    public function stories(): HasMany
    {
        return $this->hasMany(Story::class);
    }

    /**
     * Get the notifications for the user.
     *
     * @return HasMany<Notification, $this>
     */
    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    /**
     * Get the testimonials submitted by the user.
     *
     * @return HasMany<Testimonial, $this>
     */
    public function testimonials(): HasMany
    {
        return $this->hasMany(Testimonial::class);
    }

    /**
     * Remember-me is disabled because the remember_token column was removed.
     */
    public function getRememberToken(): ?string
    {
        return null;
    }

    public function setRememberToken($value): void
    {
        // no-op: column removed
    }

    public function getRememberTokenName(): string
    {
        return 'remember_token';
    }
}
