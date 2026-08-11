<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Task extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'company_id', 'lead_id', 'assigned_to', 'created_by',
        'title', 'description', 'message_template',
        'priority', 'status', 'type', 'due_date',
        'completed_at', 'automated', 'automation_flow',
    ];

    protected $casts = [
        'due_date'     => 'datetime',
        'completed_at' => 'datetime',
        'automated'    => 'boolean',
    ];

    public static array $priorities = [
        'low'    => ['label' => 'Baja',     'color' => '#6b7280'],
        'medium' => ['label' => 'Media',    'color' => '#f59e0b'],
        'high'   => ['label' => 'Alta',     'color' => '#f97316'],
        'urgent' => ['label' => 'Urgente',  'color' => '#ef4444'],
    ];

    public static array $statuses = [
        'pending'     => ['label' => 'Pendiente',    'color' => '#f59e0b'],
        'in_progress' => ['label' => 'En proceso',   'color' => '#3b82f6'],
        'completed'   => ['label' => 'Completada',   'color' => '#22c55e'],
        'cancelled'   => ['label' => 'Cancelada',    'color' => '#6b7280'],
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }

    public function assignedTo()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopePending($query)
    {
        return $query->whereIn('status', ['pending', 'in_progress']);
    }

    public function scopeOverdue($query)
    {
        return $query->pending()->where('due_date', '<', now());
    }

    public function scopeToday($query)
    {
        return $query->pending()->whereDate('due_date', today());
    }

    public function getIsOverdueAttribute(): bool
    {
        return $this->due_date && $this->due_date->isPast() && !in_array($this->status, ['completed', 'cancelled']);
    }

    public function complete(): void
    {
        $this->update(['status' => 'completed', 'completed_at' => now()]);

        if ($this->lead) {
            $this->lead->logActivity('task_completed', "Tarea completada: {$this->title}");
        }
    }
}
