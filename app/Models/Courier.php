<?php

namespace App\Models;

use Database\Factories\CourierFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Courier extends Model
{
    /** @use HasFactory<CourierFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone_number',
        'vehicle_type',
        'vehicle_plate_number',
        'level',
        'service_area',
        'joined_at',
        'is_active',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'level' => 'integer',
            'joined_at' => 'date:Y-m-d',
            'is_active' => 'boolean',
        ];
    }
}
