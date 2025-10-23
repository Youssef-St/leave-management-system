<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\TypeConge;
use App\Models\User;
class SortieConge extends Model
{
    protected $table = 'sortie_conges';

    protected $fillable = [
        'matricule',
        'type_conge_id',
        'date_debut',
        'date_fin',
    ];

   // Relations
    public function user()
    {
        return $this->belongsTo(User::class, 'matricule', 'matricule');
    }

    public function typeConge()
    {
        return $this->belongsTo(TypeConge::class, 'type_conge_id', 'id');
    }
}