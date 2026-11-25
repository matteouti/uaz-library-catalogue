<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Departement extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
    ];

    /**
     * Un département possède plusieurs cours.
     */
    public function cours()
    {
        return $this->hasMany(Cours::class, 'departement_id');
    }
}
