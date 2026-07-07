<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Seminar extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'created_by',
        'title',
        'description',
        'speaker',
        'location',
        'date',
        'start_time',
        'end_time',
        'quota',
        'registered_count',
        'status',
        'category',
        'poster',
    ];

    protected function casts(): array
    {
        return [
            'date'             => 'date',
            'registered_count' => 'integer',
            'quota'            => 'integer',
        ];
    }

    // Status constants
    const STATUS_DRAFT     = 'draft';
    const STATUS_OPEN      = 'open';
    const STATUS_CLOSED    = 'closed';
    const STATUS_CANCELLED = 'cancelled';

    // Category constants
    const CATEGORIES = [
        'teknologi',
        'bisnis',
        'kesehatan',
        'pendidikan',
        'seni',
        'hukum',
        'lingkungan',
        'lainnya',
    ];

    // Relationships
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }

    public function approvedRegistrations()
    {
        return $this->hasMany(Registration::class)->where('status', Registration::STATUS_APPROVED);
    }

    public function pendingRegistrations()
    {
        return $this->hasMany(Registration::class)->where('status', Registration::STATUS_PENDING);
    }

    // Accessors
    public function getPosterUrlAttribute(): ?string
    {
        if (!$this->poster) {
            return null;
        }
        if (str_starts_with($this->poster, 'http://') || str_starts_with($this->poster, 'https://')) {
            return $this->poster;
        }
        return url('api/storage/posters/' . basename($this->poster));
    }

    public function getAvailableQuotaAttribute(): int
    {
        return max(0, $this->quota - $this->registered_count);
    }

    public function getIsFullAttribute(): bool
    {
        return $this->registered_count >= $this->quota;
    }

    // Scopes
    public function scopeOpen($query)
    {
        return $query->where('status', self::STATUS_OPEN);
    }

    public function scopeByCategory($query, string $category)
    {
        return $query->where('category', $category);
    }

    public function scopeUpcoming($query)
    {
        return $query->where('date', '>=', now()->toDateString());
    }

    public function scopeSearch($query, string $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('title', 'like', "%{$keyword}%")
              ->orWhere('speaker', 'like', "%{$keyword}%")
              ->orWhere('location', 'like', "%{$keyword}%");
        });
    }
}
