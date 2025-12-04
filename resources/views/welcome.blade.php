@extends('layouts.app')

@section('content')
<div class="flex flex-col-reverse lg:flex-row items-center gap-12">

    <div class="flex-1 text-center lg:text-left">
        <h2 class="text-4xl font-bold mb-4">Apprenez en jouant</h2>
        <p class="text-gray-600 mb-6">
            Découvrez le réemploi, la sobriété numérique et l'univers NIRD à travers des quiz rapides et amusants.
        </p>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <a href="{{ route('quiz.level', 1) }}"
                class="btn-3d bg-green-600 text-white px-5 py-4 rounded-xl shadow-xl flex justify-center">
                <span class="face font-semibold">Apprendre</span>
            </a>

            <a href="{{ route('quiz.level', 1) }}"
                class="btn-3d bg-indigo-600 text-white px-5 py-4 rounded-xl shadow-xl flex justify-center">
                <span class="face font-semibold">Quiz</span>
            </a>

            <a href="{{ route('description') }}"
                class="btn-3d bg-gray-700 text-white px-5 py-4 rounded-xl shadow-xl flex justify-center">
                <span class="face font-semibold">À propos</span>
            </a>
        </div>

        <p class="text-gray-500 text-sm mt-6">
            Connectez-vous pour sauvegarder vos scores et débloquer vos cartes de talent !
        </p>
    </div>

    <div class="flex-1">
        <div class="rounded-xl shadow-lg bg-gradient-to-br from-blue-200 to-green-200 p-10">
            <img src="/3d-sample.png" class="mx-auto h-80" alt="Illustration 3D">
        </div>
    </div>

</div>
@endsection
