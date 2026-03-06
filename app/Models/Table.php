<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Table extends Model
{
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    protected $fillable = [
        'number',
        'seats',
        'description',
        'is_active',
    ];

    protected $table = 'tables';

    use HasFactory;
}

