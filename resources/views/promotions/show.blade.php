@extends('layouts.app')

@section('title', 'Promotion '.$promo['year'])

@section('content')

<div class="max-w-3xl mx-auto py-16 text-center">

    <h1 class="text-5xl font-bold text-blue-600">
        {{ $promo['year'] }}
    </h1>

    <p class="text-2xl mt-4 text-gray-700">
        {{ $promo['name'] }}
    </p>

</div>

@endsection
