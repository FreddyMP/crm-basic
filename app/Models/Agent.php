<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Agent extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'company_id', 'user_id', 'name', 'email', 'phone',
        'phone_whatsapp', 'photo', 'bio', 'license_number',
        'commission_rate', 'active',
    ];

    protected $casts = [
        'active' => 'boolean',
        'commission_rate' => 'decimal:2',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function leads()
    {
        return $this->hasMany(Lead::class);
    }

    public function properties()
    {
        return $this->hasMany(Property::class);
    }

    public function getPhotoUrlAttribute(): string
    {
        if ($this->photo) {
            return asset('storage/' . $this->photo);
        }
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=6366f1&color=fff&size=128';
    }

    public function getFullNameAttribute(): string
    {
        return $this->name;
    }

    public function getLeadsCountAttribute(): int
    {
        return $this->leads()->count();
    }

    public function getWonLeadsCountAttribute(): int
    {
        return $this->leads()->whereHas('stage', fn($q) => $q->where('is_won', true))->count();
    }
}
