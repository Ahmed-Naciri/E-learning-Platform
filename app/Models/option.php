<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class option extends Model
{
    use HasFactory;
    protected $fillable = [
        'id',
        'option',
        'question_id', 
    ];
    public function question()
    {
        return $this->belongsTo(question::class);
    }
}
