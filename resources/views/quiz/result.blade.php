@extends('layouts.app')

@section('content')
<div class="bg-white p-8 rounded-xl shadow max-w-xl mx-auto text-center">

    <h2 class="text-2xl font-bold mb-4">Résultat</h2>

    <p class="text-xl mb-4">
        Score : <strong>{{ $prog->score }}/3</strong>
    </p>

    @if($prog->is_completed)
        <p class="text-green-600 font-semibold">🎉 Niveau réussi !</p>
        <p class="text-gray-600">Carte talent débloquée.</p>
    @else
        <p class="text-red-600 font-semibold">Niveau non complété</p>
    @endif

    <div class="mt-6">
        <a href="{{ route('quiz.level', $prog->level_id) }}"
           class="bg-indigo-600 text-white px-5 py-2 rounded">Rejouer</a>

        <a href="{{ route('welcome') }}" class="ml-4 text-gray-700">
            Retour
        </a>
    </div>
</div>
@endsection
