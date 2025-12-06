<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Employe;




class Evenement extends Model
{
    use HasFactory;

    protected $table ="evenements" ;

    protected $fillable = [
        'titre',
        'date',
        'description',
        'lieu',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];





    public function employe()
    {
        return $this->belongsTo(Employe::class);
    }

    
}
