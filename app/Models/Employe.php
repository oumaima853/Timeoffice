<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Poste;
use App\Models\Demande;
use App\Models\TypeEmploye;
use App\Models\Conge;
use App\Models\Absence;
use App\Models\Horaire;
use App\Models\Evenement;
use App\Models\Reunion;
use App\Models\Event;

use Illuminate\Foundation\Auth\User as Authenticatable; // Importez la classe Authenticatable
use Illuminate\Notifications\Notifiable;



class Employe extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table ="employes" ;

    protected $fillable = [
        'poste_id',
        'type_employe_id',
        'nom',
        'prenom',
        'num_tel',
        'adresse',
        'date_naissance',
        'date_arrivee',
        'email',
        'est_admin',
        'password',
    ];

    protected $hidden = [
        'password', // Vous pouvez masquer le mot de passe si nécessaire
        'created_at',
        'updated_at',
    ];


    //définir la relation one to many entre Poste et Employe
    public function poste()
    {
        return $this->belongsTo(Poste::class);
    }

     //définir la relation one to many 
    public function demandes()
    {
        return $this->hasMany(Demande::class);
    }

     //définir la relation one to many 
    public function typeEmploye()
    {
        return $this->belongsTo(TypeEmploye::class);
    }


    //définir la relation one to many 
     public function conges()
    {
        return $this->hasMany(Conge::class);
    }


    //définir la relation one to many 
     public function absences()
    {
        //Avec cette méthode absences(), vous pourrez accéder à toutes les absences associées à un employé donné. Cela peut être utile si vous souhaitez récupérer toutes les absences pour un employé particulier.
        return $this->hasMany(Absence::class, 'employe_id');
    }

    public function remplaceurAbsences()
    {
        //Avec cette méthode remplaceurAbsences(), vous pourrez accéder à toutes les absences où l'employé est désigné comme remplaceur. Cela vous permettra de récupérer toutes les absences pour lesquelles un employé donné est désigné comme remplaceur.
        return $this->hasMany(Absence::class, 'remplaceur_id');
    }

    
    //définir la relation one to many 
    public function horaires()
    {
        return $this->hasMany(Horaire::class);
    }


    //définir la relation one to many 
    public function evenements()
    {
        return $this->hasMany(Evenement::class);
    }


    //définir la relation many to many 
    public function reunions()
    {
        return $this->belongsToMany(Reunion::class, 'employe_reunions');
    }


 //définir la relation one to many 
 public function events()
 {
     return $this->hasMany(Event::class);
 }



}
