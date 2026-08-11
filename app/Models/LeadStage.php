<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeadStage extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id', 'name', 'slug', 'color', 'icon', 'order', 'is_closed', 'is_won', 'active',
    ];

    protected $casts = [
        'is_closed' => 'boolean',
        'is_won' => 'boolean',
        'active' => 'boolean',
    ];

    public static array $defaults = [
        ['name' => 'Nuevo Lead',       'slug' => 'nuevo_lead',       'color' => '#6366f1', 'icon' => 'star',         'order' => 1],
        ['name' => 'Contactado',       'slug' => 'contactado',       'color' => '#f59e0b', 'icon' => 'phone',        'order' => 2],
        ['name' => 'Visita Agendada',  'slug' => 'visita_agendada',  'color' => '#3b82f6', 'icon' => 'calendar',     'order' => 3],
        ['name' => 'Visita Realizada', 'slug' => 'visita_realizada', 'color' => '#8b5cf6', 'icon' => 'home',         'order' => 4],
        ['name' => 'Negociando',       'slug' => 'negociando',       'color' => '#f97316', 'icon' => 'handshake',    'order' => 5],
        ['name' => 'Cerrado - Ganado', 'slug' => 'cerrado_ganado',   'color' => '#22c55e', 'icon' => 'trophy',       'order' => 6, 'is_closed' => true, 'is_won' => true],
        ['name' => 'Cerrado - Perdido','slug' => 'cerrado_perdido',  'color' => '#ef4444', 'icon' => 'x-circle',     'order' => 7, 'is_closed' => true],
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function leads()
    {
        return $this->hasMany(Lead::class, 'lead_stage_id');
    }

    public function scopeActive($query)
    {
        return $query->where('active', true)->orderBy('order');
    }
}
