<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Employe; 



class TypeEmploye extends Model
{
    use HasFactory;

    protected $table ="type_employes" ;

    protected $fillable = [ 'typeEmploye',];

    protected $hidden = [  'created_at', 'updated_at', ];





     //définir la relation one to many 
    public function employes()
    {
        return $this->hasMany(Employe::class);
    }



}
