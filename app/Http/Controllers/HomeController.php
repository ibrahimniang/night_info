<?php

namespace App\Http\Controllers;
use App\Models\Level;
use App\Models\Question;
use App\Models\UserProgress;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function welcome()
    {
        return view('welcome');
    }

    public function description()
    {
        return view('description');
    }
}
