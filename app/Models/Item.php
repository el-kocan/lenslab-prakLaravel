<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    // Mendefinisikan nama tabel
    protected $table = 'items';
    
    // Mendefinisikan primary key
    protected $primaryKey = 'item_id';
    
    // Kolom yang bisa diisi (mass assignment)
    protected $fillable = [
        'item_name',
        'category_id',
        'price_per_day',
        'stock',
        'description',
        'item_photo',
        'created_by'
    ];
    
    // Cast tipe data
    protected $casts = [
        'price_per_day' => 'decimal:2',
        'stock' => 'integer',
        'category_id' => 'integer',
        'created_by' => 'integer',
    ];

    /**
     * Relationship to Rentals
     */
    public function rentals()
    {
        return $this->hasMany(Rental::class, 'item_id', 'item_id');
    }
}