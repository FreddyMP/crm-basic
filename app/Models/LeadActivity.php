<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeadActivity extends Model
{
    protected $fillable = [
        'lead_id', 'user_id', 'type', 'subject', 'description',
        'from_stage', 'to_stage', 'metadata',
    ];

    protected $casts = [
        'metadata' => 'array',
    ];

    public static array $typeIcons = [
        'stage_change'    => 'arrow-right-circle',
        'note'            => 'file-text',
        'call'            => 'phone',
        'email'           => 'mail',
        'whatsapp'        => 'message-circle',
        'visit'           => 'home',
        'task_completed'  => 'check-circle',
        'system'          => 'cpu',
    ];

    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getIconAttribute(): string
    {
        return self::$typeIcons[$this->type] ?? 'activity';
    }
}
