<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AutomationLog extends Model
{
    protected $fillable = [
        'automation_flow_id', 'lead_id', 'status', 'notes', 'result',
    ];

    protected $casts = [
        'result' => 'array',
    ];

    public function flow()
    {
        return $this->belongsTo(AutomationFlow::class, 'automation_flow_id');
    }

    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }
}
