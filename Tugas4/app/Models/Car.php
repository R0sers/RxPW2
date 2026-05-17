<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    protected $table = 'car'; // ← tambahkan ini
    
    protected $fillable = ['merk', 'model', 'color', 'year', 'picture'];
}