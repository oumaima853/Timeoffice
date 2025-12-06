<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Employe;



class Absence extends Model
{
    use HasFactory;

    protected $table ="absences" ;
    protected $fillable = [
        'employe_id',
        'remplaceur_id',
        'statut',
        'periode_absence',
        'raison',
        'nbr_jours_absence',
        'nbr_max_absence',
        'necessite',
        'nbr_heure_supp',
    ];
    protected $hidden = [
        'created_at',
        'updated_at',
    ];







    //définir la relation one to many 
    public function employe()
    {
        return $this->belongsTo(Employe::class, 'employe_id');
    }

    public function remplaceur()
    {
        return $this->belongsTo(Employe::class, 'remplaceur_id');
    }
    
}
