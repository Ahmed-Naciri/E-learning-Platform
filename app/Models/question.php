<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class question extends Model
{
    use HasFactory;
    protected $fillable = [
        'id',
        'title',
        'score',
        'quiz_id',
        'answer',    
    ];

    public function exam()
    {
        return $this->belongsTo(quiz::class);
    }
    
    public function options(){
        return $this->hasMany(option::class,'question_id');
    }
}
