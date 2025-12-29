<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Withdraw extends Model
{
    use HasFactory;
            /* @var array
    */
   protected $fillable = [
    'itemcode',
    'itemname',
    'quantity',
    'model',
    'brand',
    'unit_price',
    'withdraw_user',
    'withdraw_department',
    'withdraw_representative',
];
}
