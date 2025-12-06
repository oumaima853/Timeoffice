<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Demande;



class TypeDemande extends Model
{
    use HasFactory;

    protected $table ="type_demandes" ;

    protected $fillable = [
        'type_demande',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];




     //définir la relation one to many 
    public function demandes()
    {
        return $this->hasMany(Demande::class);
    }

}
