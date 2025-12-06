<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Employe;


class Event extends Model
{
    use HasFactory;
    protected $table ="events" ;

    protected $fillable = [
        'title',
        'start',
        'end',
        'employe_id',


        
    ];




//définir la relation one to many 
public function employe()
{
    return $this->belongsTo(Employe::class);
}



}
