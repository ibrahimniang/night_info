@extends('layouts.app')

@section('content')
<h2 class="text-3xl font-bold mb-6">Mes Cartes Talent</h2>

<div class="grid grid-cols-1 sm:grid-cols-3 gap-6">

    @foreach($progresses as $p)
    <div class="bg-white p-5 rounded-xl shadow text-center border
                {{ $p->is_completed ? 'border-green-600' : 'border-gray-300' }}">

        <h3 class="font-bold text-lg mb-2">{{ $p->level->title }}</h3>

        <p class="text-gray-600 mb-2">Score : {{ $p->score }}/3</p>

        @if($p->is_completed)
            <span class="text-green-600 font-semibold">Débloqué</span>
        @else
            <span class="text-gray-500">Non débloqué</span>
        @endif
    </div>
    @endforeach

</div>
@endsection
