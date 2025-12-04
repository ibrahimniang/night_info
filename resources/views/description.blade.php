@extends('layouts.app')

@section('content')
<div class="bg-white p-8 rounded-xl shadow max-w-3xl mx-auto">

    <h2 class="text-3xl font-bold mb-4">Qu'est-ce que NIRD Quest ?</h2>

    <p class="text-gray-700 leading-relaxed mb-6">
        NIRD Quest est une plateforme d'apprentissage ludique qui aide les étudiants
        à découvrir le réemploi, Linux, la sobriété numérique et les enjeux du numérique responsable.
    </p>

    <h3 class="text-xl font-semibold mb-2">Fonctionnement</h3>
    <ul class="list-disc pl-6 text-gray-700 space-y-2">
        <li>3 niveaux progressifs</li>
        <li>3 questions par niveau (Vrai/Faux)</li>
        <li>Pas besoin de compte pour jouer</li>
        <li>Les invités peuvent tester mais rien n’est sauvegardé</li>
        <li>Les utilisateurs connectés gagnent des cartes talent</li>
        <li>Score total enregistré automatiquement</li>
    </ul>
</div>
@endsection
