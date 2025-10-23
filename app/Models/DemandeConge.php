<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\HistoriqueConge;
use App\Models\TypeConge;

class DemandeConge extends Model
{
    protected $table = 'demandes_conges';

    protected $fillable = [
        'user_matricule',
        'type_conge_id',
        'date_debut',
        'date_fin',
        'commentaire',
        'statut',
        'reponse_commentaire',
    ];

    public $timestamps = true;

    // Relations
    public function user()
    {
        return $this->belongsTo(User::class, 'user_matricule', 'matricule');
    }

    public function typeConge()
    {
        return $this->belongsTo(TypeConge::class, 'type_conge_id', 'id');
    }

    public function historiques()
    {
        return $this->hasMany(HistoriqueConge::class, 'demande_id', 'id');
    }


}
