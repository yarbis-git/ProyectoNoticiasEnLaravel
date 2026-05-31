<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Editor extends Model
{
    protected $table = 'editors';
    protected $primaryKey = 'idEditor';
    public $timestamps = false; // Cambiar a true si usas $table->timestamps()

    // Relación: Un editor tiene muchas propuestas de contenido
    public function contents()
    {
        return $this->hasMany(TableContent::class, 'idEditor', 'idEditor');
    }
}
