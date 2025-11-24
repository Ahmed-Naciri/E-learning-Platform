<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Formation extends Model
{
    use HasFactory;
    //function Enseignant(){
    //    return $this->belongsTo(Enseignant::class,'enseignant_id');
    //}

    public function cours()
    {
        return $this->hasMany(Cour::class, 'formation_id');
    }
    public function quizzes()
    {
        return $this->hasMany(Quiz::class);
    }
}
