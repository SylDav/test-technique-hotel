<?php

namespace App\Models;

use App\Enums\StayStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stay extends Model
{
    /** @use HasFactory<\Database\Factories\StayFactory> */
    use HasFactory;

    public const SORTABLE = ['start_date', 'price'];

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

    public function scopeSort($query, $column, $direction)
    {
        $column = in_array($column, self::SORTABLE, true) ? $column : 'start_date';
        $direction = $direction === 'asc' ? 'asc' : 'desc';

        return $query->orderBy($column, $direction);
    }
}
