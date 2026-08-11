<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WhatsappTemplate extends Model
{
    protected $fillable = [
        'company_id', 'name', 'category', 'body', 'variables', 'active',
    ];

    protected $casts = [
        'variables' => 'array',
        'active'    => 'boolean',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function render(array $data = []): string
    {
        $text = $this->body;
        foreach ($data as $key => $value) {
            $text = str_replace('{' . $key . '}', $value, $text);
        }
        return $text;
    }
}
