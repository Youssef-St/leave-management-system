<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Visite extends Model
{
    
    protected $table = 'visites';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'matricule',
        'created_at',
        'updated_at',
    ];

    /**
     * Relation avec l'utilisateur (User) via le matricule.
     */
    // Dans App\Models\Visite
    public function user()
    {
        return $this->belongsTo(User::class, 'matricule', 'matricule');
    }
}
