<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Empr extends Model
{
    protected $table = 'empr';

    protected $primaryKey = 'id_empr';

    public $timestamps = false;
}
