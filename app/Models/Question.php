<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Question extends Model
{
    use HasFactory;

    protected $fillable = ['level_id','question_text','correct_answer'];

    public function level()
    {
        return $this->belongsTo(Level::class);
    }
}
