<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class UserProgress extends Model
{
    use HasFactory;

    protected $fillable = ['user_id','level_id','score','is_completed'];

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    public function level()
    {
        return $this->belongsTo(Level::class);
    }
}
