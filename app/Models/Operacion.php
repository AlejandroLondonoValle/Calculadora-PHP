<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Operacion extends Model
{
    use HasFactory;

    // Solo se agrega esta propiedad para solucionar la MassAssignmentException
    protected $fillable = ['numero1', 'simbolo', 'numero2', 'resultado'];
}
