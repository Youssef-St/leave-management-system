<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HistoriqueConge extends Model
{
    // Nom de la table si Laravel ne la devine pas correctement
    protected $table = 'historique_conges';

    // clé primaire = id, donc pas besoin de la redéfinir
    protected $fillable = [
        'demande_id',
        'action',
        'fait_par',
        'commentaire',
        'date_action',
    ];

    // si tu n’as pas de colonnes created_at / updated_at
    public $timestamps = false;

    // Relations
    public function demande()
    {
        return $this->belongsTo(DemandeConge::class, 'demande_id');
    }
}
