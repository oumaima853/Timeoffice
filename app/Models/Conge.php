<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Employe;
use App\Models\TypeConge;



class Conge extends Model
{
    use HasFactory;

    protected $table ="conges" ;

    protected $fillable = [
        'employe_id',
        'type_conge_id',
        'date_debut',
        'date_fin',
        'nbr_jours',
        'raison',
        'statut',
        'photo',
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


    //définir la relation one to many 
    public function typeConge()
    {
        return $this->belongsTo(TypeConge::class);
    }

    // implémenté le logique métier pour les congé selon leur type 

    public function VerifierConge($conge)
{
    $employe = Employe::find($conge->employe_id);
    if($employe){
        // Récupérer le nom du type de congé associé au congé
        $nomTypeConge = $conge->typeConge->nom_conge;

        // Récupérer les valeurs de $nbrMaxAnnee et $nbrMaxPris pour le type de congé spécifié
        $typeConge = TypeConge::where('nom_conge', $nomTypeConge)->first();

        // Vérifier si le type de congé est présent
        if($typeConge){
            // Accéder aux propriétés spécifiques du type de congé
            $nbrMaxAnnee = $typeConge->nbr_jours_max_annee;
            $nbrMaxPris = $typeConge->nbr_jours_max_pris;

            $nbrJoursSaisie = $conge->nbr_jours;

            $nbrDejaPris = $employe->nbr_conge_pris;
            $x = $nbrDejaPris + $nbrJoursSaisie;

            if($nbrJoursSaisie <= $nbrMaxPris && $x <= $nbrMaxAnnee){
                return true;
            } else {
                return false;
            }
        } else {
            // Gérer le cas où le type de congé n'est pas trouvé
            return false;
        }
    } else {
        return false;
    }
}

































    
}
