<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Administrator extends Model
{
    protected $table = 'administrators';
    protected $primaryKey = 'idAdmin';
    public $timestamps = false;

    // Relación: Un administrador hace muchas revisiones
    public function reviews()
    {
        return $this->hasMany(PublicationReview::class, 'idAdmin', 'idAdmin');
    }
}
