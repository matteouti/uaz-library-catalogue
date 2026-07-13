<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Author extends Model
{

    protected $table = 'authors';

    protected $primaryKey = 'author_id';

    public $timestamps = false;

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    // Un auteur possède plusieurs notices
    public function notices()
    {
        return $this->belongsToMany(
            Notice::class,
            'responsability',
            'responsability_author',
            'responsability_notice'
        );
    }
}
