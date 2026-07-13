<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocLocation extends Model
{
    protected $table = 'docs_location';

    protected $primaryKey = 'idlocation';

    public $timestamps = false;
}
