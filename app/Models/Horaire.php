<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Employe;



class Horaire extends Model
{
    use HasFactory;

    protected $table ="horaires" ;

    protected $fillable = [
        'employe_id',
        'heure_debut',
        'heure_fin',
        'periode',
        'pause',
        'date_jour',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];






    //définir la relation one to many 
    public function employe()
    {
        return $this->belongsTo(Employe::class);
    }
}
