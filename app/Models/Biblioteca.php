<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Biblioteca extends Model
{
    protected $table = 'bibliotecas';
    
    protected $fillable = [
        'nombre',
    ];

    public function libros()
    {
        return $this->hasMany(Libro::class);
    }
}
