@extends('layouts.app')

@section('content')
<div class="bg-white p-6 rounded-xl shadow max-w-xl mx-auto text-center">
    <h2 class="text-2xl font-bold mb-4">Score total</h2>

    <p class="text-5xl font-extrabold text-indigo-600">
        {{ $total }}
    </p>
</div>
@endsection
