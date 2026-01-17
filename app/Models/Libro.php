<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Libro extends Model
{
    protected $table = 'libros';
    
    protected $fillable = [
        'nombre',
        'paginas',
        'biblioteca_id'
    ];

    public function biblioteca() 
    {
        return $this->belongsTo(Biblioteca::class);
    }
}
