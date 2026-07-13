<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bulletin extends Model
{
    protected $table = 'bulletins';

    protected $primaryKey = 'bulletin_id';

    public $timestamps = false;

    // =========================
    // NOTICE
    // =========================
    public function notice()
    {
        return $this->belongsTo(
            Notice::class,
            'bulletin_notice',
            'notice_id'
        );
    }

    // =========================
    // EXEMPLAIRES
    // =========================



    public function exemplaires()
    {
        return $this->hasMany(
            Exemplaire::class,
            'expl_bulletin',
            'bulletin_id'
        );
    }
}
