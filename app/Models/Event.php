<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'venue',
        'start_at',
        'end_at',
        'capacity',
        'price',
    ];

    /**
     * Cast date/time fields to Carbon instances so ->format() works in views.
     *
     * @var array<string,string>
     */
    protected $casts = [
        'start_at' => 'datetime',
        'end_at' => 'datetime',
    ];
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}
