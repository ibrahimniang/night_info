<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Level;
use App\Models\Question;
use App\Models\UserProgress;
use Illuminate\Support\Facades\Auth;

class QuizController extends Controller
{
    public function show($id)
    {
        $level = Level::findOrFail($id);
        $questions = $level->questions->take(3);

        return view('quiz.level', compact('level', 'questions'));
    }

    public function submit(Request $request, $id)
    {
        $level = Level::findOrFail($id);
        $answers = $request->answers ?? [];

        $score = 0;

        foreach ($level->questions->take(3) as $q) {
            if (
                isset($answers[$q->id]) &&
                (bool)$answers[$q->id] === (bool)$q->correct_answer
            ) {
                $score++;
            }
        }

        // invité / non connecté → juste afficher le score
        if (!Auth::check()) {
            return back()->with('score', $score);
        }

        // utilisateur connecté → enregistrer
        UserProgress::updateOrCreate(
            ['user_id' => Auth::id(), 'level_id' => $id],
            ['score' => $score, 'is_completed' => $score >= 2]
        );

        return redirect()->route('quiz.result', $id);
    }

    public function result($id)
    {
        $prog = UserProgress::where('user_id', Auth::id())
                            ->where('level_id', $id)
                            ->firstOrFail();

        return view('quiz.result', compact('prog'));
    }

    public function talents()
    {
        $progresses = UserProgress::where('user_id', Auth::id())->get();
        return view('profile.talents', compact('progresses'));
    }

    public function score()
    {
        $total = UserProgress::where('user_id', Auth::id())->sum('score');
        return view('profile.score', compact('total'));
    }
}
