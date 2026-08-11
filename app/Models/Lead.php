<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Lead extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'company_id', 'lead_stage_id', 'agent_id', 'property_id',
        'first_name', 'last_name', 'email', 'phone', 'phone_whatsapp',
        'document_id', 'nationality', 'occupation',
        'interest_type', 'property_type', 'budget_min', 'budget_max', 'currency',
        'preferred_zone', 'source', 'source_detail', 'notes',
        'last_activity_at', 'closed_at', 'lost_reason',
    ];

    protected $casts = [
        'budget_min' => 'decimal:2',
        'budget_max' => 'decimal:2',
        'last_activity_at' => 'datetime',
        'closed_at' => 'datetime',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function stage()
    {
        return $this->belongsTo(LeadStage::class, 'lead_stage_id');
    }

    public function agent()
    {
        return $this->belongsTo(Agent::class);
    }

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function activities()
    {
        return $this->hasMany(LeadActivity::class)->orderByDesc('created_at');
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    public function whatsappMessages()
    {
        return $this->hasMany(WhatsappMessage::class);
    }

    public function getFullNameAttribute(): string
    {
        return trim($this->first_name . ' ' . $this->last_name);
    }

    public function getInitialsAttribute(): string
    {
        $parts = explode(' ', $this->full_name);
        $initials = '';
        foreach (array_slice($parts, 0, 2) as $part) {
            $initials .= strtoupper(substr($part, 0, 1));
        }
        return $initials ?: 'NN';
    }

    public function getDaysSinceLastActivityAttribute(): int
    {
        if ($this->last_activity_at) {
            return (int) $this->last_activity_at->diffInDays(now());
        }
        return (int) $this->created_at->diffInDays(now());
    }

    public function scopeForCompany($query, int $companyId)
    {
        return $query->where('company_id', $companyId);
    }

    public function scopeOpen($query)
    {
        return $query->whereHas('stage', fn($q) => $q->where('is_closed', false));
    }

    public function scopeCold($query, int $days = 15)
    {
        return $query->open()
            ->where(function ($q) use ($days) {
                $q->where('last_activity_at', '<', now()->subDays($days))
                  ->orWhere(function ($q2) use ($days) {
                      $q2->whereNull('last_activity_at')
                         ->where('created_at', '<', now()->subDays($days));
                  });
            });
    }

    public function touchActivity(): void
    {
        $this->update(['last_activity_at' => now()]);
    }

    public function logActivity(string $type, string $description, ?int $userId = null, array $extra = []): LeadActivity
    {
        $this->touchActivity();
        return $this->activities()->create(array_merge([
            'user_id'     => $userId ?? auth()->id(),
            'type'        => $type,
            'description' => $description,
        ], $extra));
    }
}
