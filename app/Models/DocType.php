<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocType extends Model
{


    protected $table = 'docs_type';

    protected $primaryKey = 'idtyp_doc';

    public $timestamps = false;
}
