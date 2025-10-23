<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TypeConge extends Model
{
    // Nom réel de la table (parce que Laravel attendrait "type_conges")
    protected $table = 'types_conges';

    // Colonnes qu’on peut remplir avec create() ou update()
    protected $fillable = [
        'nom',
        'description',
    ];
    public $timestamps = false;  

}
