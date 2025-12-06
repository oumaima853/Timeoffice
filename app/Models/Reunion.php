<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Employe;




class Reunion extends Model
{
    use HasFactory;
    protected $table ="reunions" ;

    protected $fillable = [
        'sujet_reunion',
        'lieu',
        'date_debut',
        'date_fin',
        'statutReunion',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];




        //définir la relation many to many 
        public function employes()
        {
            return $this->belongsToMany(Employe::class, 'employe_reunions');
        }




}
