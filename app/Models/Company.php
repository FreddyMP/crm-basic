<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Company extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name', 'slug', 'logo', 'email', 'phone', 'address',
        'city', 'country', 'website', 'tax_id', 'plan', 'active', 'settings',
    ];

    protected $casts = [
        'active' => 'boolean',
        'settings' => 'array',
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function agents()
    {
        return $this->hasMany(Agent::class);
    }

    public function leads()
    {
        return $this->hasMany(Lead::class);
    }

    public function properties()
    {
        return $this->hasMany(Property::class);
    }

    public function leadStages()
    {
        return $this->hasMany(LeadStage::class)->orderBy('order');
    }

    public function automationFlows()
    {
        return $this->hasMany(AutomationFlow::class);
    }

    public function whatsappSessions()
    {
        return $this->hasMany(WhatsappSession::class);
    }

    public function getLogoUrlAttribute(): string
    {
        if ($this->logo) {
            return asset('storage/' . $this->logo);
        }
        return asset('images/default-company.png');
    }
}
