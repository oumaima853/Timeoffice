<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Employe;
use App\Models\TypeDemande;



class Demande extends Model
{
    use HasFactory;

    protected $table ="demandes" ;


    protected $fillable = [
        'employe_id',
        'type_demande_id',
        'statut',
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
    public function typeDemande()
    {
        return $this->belongsTo(TypeDemande::class);
    }


}
