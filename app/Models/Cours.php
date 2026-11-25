<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cours extends Model
{
    use HasFactory;

    protected $fillable = [
        'departement_id',
        'name',
    ];

    /**
     * Un cours appartient à un département.
     */
    public function departement()
    {
        return $this->belongsTo(Departement::class, 'departement_id');
    }
}
