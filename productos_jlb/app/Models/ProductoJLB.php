<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductoJLB extends Model
{
    use HasFactory;

    protected $table = 'producto_j_l_b_s';

    protected $fillable = [
        'nombre',
        'precio',
        'stock'
    ];
}
