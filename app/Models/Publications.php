<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Publications extends Model
{
    protected $table = 'publications';
    protected $primaryKey = 'idPublic';
    public $timestamps = false;

    public function review()
    {
        return $this->belongsTo(PublicationReview::class, 'idReview', 'idReview');
    }
}
