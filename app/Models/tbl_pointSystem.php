<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class tbl_pointSystem extends Model
{
    use HasFactory;

    protected $table = 'tbl_pointSystem';

    protected $fillable = [
    'engineer',
    'details',
    'points',
    'amount',
    'defense',
    'status',
    'type'
];
    
   
}
