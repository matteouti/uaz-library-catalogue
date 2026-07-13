<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exemplaire extends Model
{


    protected $table = 'exemplaires';

    protected $primaryKey = 'expl_id';

    public $timestamps = false;

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    // L'exemplaire appartient à une notice
    public function notice()
    {
        return $this->belongsTo(
            Notice::class,
            'expl_notice',
            'notice_id'
        );
    }

    // Section
    public function section()
    {
        return $this->belongsTo(
            DocSection::class,
            'expl_section',
            'idsection'
        );
    }

    // Type de document
    public function type()
    {
        return $this->belongsTo(
            DocType::class,
            'expl_typdoc',
            'idtyp_doc'
        );
    }

    // Localisation
    public function location()
    {
        return $this->belongsTo(
            DocLocation::class,
            'expl_location',
            'idlocation'
        );
    }
}
