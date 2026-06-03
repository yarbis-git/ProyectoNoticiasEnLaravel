<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TableContent extends Model
{
    protected $table = 'tablecontent';
    protected $primaryKey = 'idContent';
    public $timestamps = false;

    /**
     * Relación inversa: El contenido fue propuesto por un Editor.
     */
    public function editor(): BelongsTo
    {
        return $this->belongsTo(Editor::class, 'idEditor', 'idEditor');
    }

    /**
     * Relación directa: Una propuesta de contenido puede acumular un histórico de revisiones.
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(PublicationReview::class, 'idContent', 'idContent');
    }
}
