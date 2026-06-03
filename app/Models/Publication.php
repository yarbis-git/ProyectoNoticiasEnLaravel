<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Publication extends Model
{
    protected $table = 'publications';
    protected $primaryKey = 'idPublic';
    public $timestamps = false;

    public function review(): BelongsTo
    {
        return $this->belongsTo(PublicationReview::class, 'idReview', 'idReview');
    }
}
