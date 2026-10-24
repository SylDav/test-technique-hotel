<?php

namespace App\Models;

use App\Enums\StayStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stay extends Model
{
    /** @use HasFactory<\Database\Factories\StayFactory> */
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'room_number',
        'start_date',
        'end_date',
        'price',
        'status',
    ];

    protected function casts()
    {
        return [
            'start_date' => 'date:d/m/Y',
            'end_date' => 'date:d/m/Y',
            'price' => 'decimal:2',
            'status' => StayStatus::class,
        ];
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}
