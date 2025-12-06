<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Poste;


class Service extends Model
{
    use HasFactory;

protected $table ="services" ;
protected $fillable = ['nom_service', 'chef_service_id',];
protected $hidden = ['created_at','updated_at', ];



    //définir la relation one to many 
    public function postes()
    {
        return $this->hasMany(Poste::class);
    }
}
