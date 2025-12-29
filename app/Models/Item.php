<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;
        /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'itemcode',
        'itemname',
        'quantity',
        'unit_price',
        'brand',
        'category',
        'warehouse',
    ];
}
