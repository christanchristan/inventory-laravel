<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Warehouse extends Model
{
    use HasFactory;
        /* @var array
    */
   protected $fillable = [
    'warehousecode',
    'warehousename',
    'location',
    'description',
    'created_by',
    'status',
];
}
