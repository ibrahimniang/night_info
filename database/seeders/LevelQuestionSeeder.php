<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Level;
use App\Models\Question;

class LevelQuestionSeeder extends Seeder
{
    public function run()
    {
        $levels = [
            ['title'=>'Level 1 — Bases du réemploi','description'=>'Découverte du réemploi','is_locked'=>false],
            ['title'=>'Level 2 — Logiciels libres','description'=>'Introduction aux logiciels libres','is_locked'=>false],
            ['title'=>'Level 3 — Durabilité','description'=>'Sobriété numérique avancée','is_locked'=>false],
        ];

        foreach ($levels as $idx => $lvl) {
            $level = Level::create($lvl);

            // 3 questions exemples (tu peux remplacer)
            Question::create([
                'level_id' => $level->id,
                'question_text' => 'Cet ordinateur peut être réemployé s’il fonctionne encore.',
                'correct_answer' => true
            ]);
            Question::create([
                'level_id' => $level->id,
                'question_text' => 'Il faut systématiquement remplacer un OS quand il n’est plus supporté.',
                'correct_answer' => false
            ]);
            Question::create([
                'level_id' => $level->id,
                'question_text' => 'Les logiciels libres permettent de réduire les coûts de licence.',
                'correct_answer' => true
            ]);
        }
    }
}
