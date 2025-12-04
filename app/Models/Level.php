<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Level extends Model
{
    use HasFactory;

    protected $fillable = ['title','description','is_locked'];

    public function questions()
    {
        return $this->hasMany(Question::class);
    }
}
