<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notice extends Model
{


    protected $table = 'notices';

    protected $primaryKey = 'notice_id';

    public $timestamps = false;

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    // Une notice possède plusieurs auteurs
    public function authors()
    {
        return $this->belongsToMany(
            Author::class,
            'responsability',
            'responsability_notice',
            'responsability_author'
        );
    }

    // Une notice possède plusieurs exemplaires
    public function exemplaires()
    {
        return $this->hasMany(
            Exemplaire::class,
            'expl_notice',
            'notice_id'
        );
    }

    public function bulletins()
    {
        return $this->hasMany(
            Bulletin::class,
            'bulletin_notice',
            'notice_id'
        );
    }

}
