<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PublicationReview extends Model
{
    protected $table = 'tablecontent';
    protected $primaryKey = 'idContent';
    public $timestamps = false;

    // Relación inversa: El contenido pertenece a un Editor
    public function editor()
    {
        return $this->belongsTo(Editor::class, 'idEditor', 'idEditor');
    }

    // Relación: Un contenido puede tener muchas revisiones histórico
    public function reviews()
    {
        return $this->hasMany(PublicationReview::class, 'idContent', 'idContent');
    }
}
