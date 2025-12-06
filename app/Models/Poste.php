<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Employe;
use App\Models\Service;



class Poste extends Model
{
    use HasFactory;

    protected $table ="postes" ;

    protected $fillable = [ 'nom_poste', 'salaire_poste', 'service_id',];

    protected $hidden = [  'created_at','updated_at',];








    //définir la relation one to many entre Poste et Employe
    public function employes()
    {
        return $this->hasMany(Employe::class , foreignkey);
    }

    //définir la relation one to many 
    public function service()
    {
        return $this->belongsTo(Service::class);
    }


}
