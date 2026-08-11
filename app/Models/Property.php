<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Property extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'company_id', 'agent_id', 'code', 'title', 'description',
        'type', 'operation', 'price', 'rent_price', 'currency',
        'address', 'city', 'sector', 'province', 'latitude', 'longitude',
        'area_total', 'area_construction', 'bedrooms', 'bathrooms',
        'parking_spaces', 'floors', 'has_pool', 'has_garden',
        'has_terrace', 'furnished', 'amenities', 'images', 'status', 'featured',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'rent_price' => 'decimal:2',
        'area_total' => 'decimal:2',
        'area_construction' => 'decimal:2',
        'has_pool' => 'boolean',
        'has_garden' => 'boolean',
        'has_terrace' => 'boolean',
        'furnished' => 'boolean',
        'featured' => 'boolean',
        'amenities' => 'array',
        'images' => 'array',
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
    ];

    public static array $types = [
        'casa' => 'Casa',
        'apartamento' => 'Apartamento',
        'villa' => 'Villa',
        'nave' => 'Nave Industrial',
        'terreno' => 'Terreno',
    ];

    public static array $operations = [
        'venta' => 'Venta',
        'alquiler' => 'Alquiler',
        'venta_alquiler' => 'Venta / Alquiler',
    ];

    public static array $statuses = [
        'available' => 'Disponible',
        'reserved' => 'Reservado',
        'sold' => 'Vendido',
        'rented' => 'Alquilado',
        'inactive' => 'Inactivo',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function agent()
    {
        return $this->belongsTo(Agent::class);
    }

    public function leads()
    {
        return $this->hasMany(Lead::class);
    }

    public function getTypeNameAttribute(): string
    {
        return self::$types[$this->type] ?? $this->type;
    }

    public function getOperationNameAttribute(): string
    {
        return self::$operations[$this->operation] ?? $this->operation;
    }

    public function getMainImageAttribute(): ?string
    {
        $images = $this->images ?? [];
        return count($images) > 0 ? asset('storage/' . $images[0]) : null;
    }

    public function getFormattedPriceAttribute(): string
    {
        if ($this->price) {
            return $this->currency . ' ' . number_format($this->price, 0, '.', ',');
        }
        return 'Precio a consultar';
    }
}
