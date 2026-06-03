<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PublicationReview extends Model
{
    // Vinculación formal con la tabla física en formato snake_case
    protected $table = 'publication_reviews';
    protected $primaryKey = 'idReview';
    public $timestamps = false;

    protected $casts = [
        'approve' => 'boolean',
    ];

    /**
     * Relación inversa: La revisión pertenece a una propuesta de contenido específica.
     */
    public function content(): BelongsTo
    {
        return $this->belongsTo(TableContent::class, 'idContent', 'idContent');
    }

    /**
     * Relación inversa: La revisión fue ejecutada por un Administrador.
     */
    public function administrator(): BelongsTo
    {
        return $this->belongsTo(Administrator::class, 'idAdmin', 'idAdmin');
    }

    /**
     * Relación directa: Una revisión aprobada genera un artículo publicado.
     */
    public function publication(): HasOne
    {
        return $this->hasOne(Publication::class, 'idReview', 'idReview');
    }
}
