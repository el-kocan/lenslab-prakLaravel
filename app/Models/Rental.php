<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rental extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'item_id',
        'rental_start',
        'rental_end',
        'document',
        'status'
    ];

    protected $casts = [
        'rental_start' => 'date',
        'rental_end' => 'date',
    ];

    // Relationship to User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relationship to Item
    public function item()
    {
        return $this->belongsTo(Item::class, 'item_id', 'item_id');
    }
}
