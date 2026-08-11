<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AutomationFlow extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id', 'name', 'slug', 'description',
        'trigger_type', 'trigger_conditions', 'actions',
        'delay_hours', 'active',
    ];

    protected $casts = [
        'trigger_conditions' => 'array',
        'actions'            => 'array',
        'active'             => 'boolean',
        'delay_hours'        => 'integer',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function logs()
    {
        return $this->hasMany(AutomationLog::class);
    }

    public function scopeActive($query)
    {
        return $query->where('active', true);
    }
}
