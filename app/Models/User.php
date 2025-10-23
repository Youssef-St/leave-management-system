<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'users';
    protected $primaryKey = 'matricule';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['matricule','nom','prenom','email','password','role'];

    protected $hidden = ['password'];

    // Laravel utilise email par défaut, donc on lui dit d'utiliser "matricule"
    public function getAuthIdentifierName()
    {
        return 'matricule';
    }
}


