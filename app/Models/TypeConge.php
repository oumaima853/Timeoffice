<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Conge;



class TypeConge extends Model
{
    use HasFactory;
    protected $table ="type_conges" ;

    protected $fillable = [
        'nom_conge',
        'code_unique',
        'nbr_jours_max_annee',
        'nbr_jours_max_pris',
    ];
    protected $hidden = [
        'created_at',
        'updated_at',
    ];



    //définir la relation one to many 
    public function conges()
    {
        return $this->hasMany(Conge::class);
    }


    
}
