<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WhatsappMessage extends Model
{
    protected $fillable = [
        'company_id', 'lead_id', 'whatsapp_session_id', 'user_id',
        'wa_message_id', 'from_number', 'to_number', 'direction',
        'type', 'body', 'media_url', 'status', 'sent_at',
    ];

    protected $casts = [
        'sent_at' => 'datetime',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }

    public function session()
    {
        return $this->belongsTo(WhatsappSession::class, 'whatsapp_session_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getIsOutboundAttribute(): bool
    {
        return $this->direction === 'outbound';
    }
}
