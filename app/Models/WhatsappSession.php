<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WhatsappSession extends Model
{
    protected $fillable = [
        'company_id', 'name', 'phone_number', 'phone_id', 'waba_id',
        'api_token', 'status', 'last_connected_at',
    ];

    protected $casts = [
        'last_connected_at' => 'datetime',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function messages()
    {
        return $this->hasMany(WhatsappMessage::class);
    }

    public function getIsConnectedAttribute(): bool
    {
        return $this->status === 'connected';
    }
}
