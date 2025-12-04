@extends('layouts.app')

@section('content')
<div class="bg-white p-6 rounded-xl shadow max-w-2xl mx-auto">
    <h2 class="text-2xl font-bold mb-4">{{ $level->title }}</h2>

    @if(session('score'))
        <div class="bg-green-200 text-green-800 p-4 rounded mb-4">
            Score invité : <strong>{{ session('score') }}/3</strong>
            <br>
            <a href="{{ route('register') }}" class="underline">
                Crée un compte pour sauvegarder tes scores !
            </a>
        </div>
    @endif

    <form method="POST" action="{{ route('quiz.submit', $level->id) }}">
        @csrf

        <div class="space-y-5">
            @foreach($questions as $q)
            <div class="border p-4 rounded-lg">
                <p class="font-semibold">{{ $q->question_text }}</p>

                <label class="block mt-2">
                    <input type="radio" name="answers[{{ $q->id }}]" value="1"> Vrai
                </label>

                <label class="block">
                    <input type="radio" name="answers[{{ $q->id }}]" value="0"> Faux
                </label>
            </div>
            @endforeach
        </div>

        <button class="mt-6 px-5 py-2 bg-indigo-600 text-white rounded-lg">
            Valider
        </button>
    </form>
</div>
@endsection
