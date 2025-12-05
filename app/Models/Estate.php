<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Estate extends Model
{
    /** @use HasFactory<\Database\Factories\EstateFactory> */
    use HasFactory;

    /**
     * use fillable to allow mass assignment for these fields
     * this is important for security
     * use casts to convert fields to specific data types
     * for example, converting 'price' to decimal and 'featured' to boolean
     *  */
    protected $fillable = [
        'title', 'description', 'price', 'bedrooms', 'bathrooms',
        'area', 'location', 'type', 'status', 'image', 'featured'
    ];
    protected $casts = [
        'price' => 'decimal:2',
        'featured' => 'boolean',
    ];
}
