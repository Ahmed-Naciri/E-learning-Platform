<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class quiz extends Model
{
    use HasFactory;
    use HasFactory;
    protected $fillable = [
        'id',
        'title',
        'description',
        'QPicture',
        'formation_id',
        
    ];
    public function questions(){
        return $this->hasMany(question::class,'quiz_id');
    }
    public function formation()
    {
        return $this->belongsTo(Formation::class, 'formation_id');
    }
}
