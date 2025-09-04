@extends('layouts.app')

@section('title', 'Harmony Music - News Item')

@section('content')
<section class="max-w-4xl mx-auto py-16 px-6">
    <h1 class="text-3xl font-bold mb-6">News Article: {{ $item['title'] }}</h1>
    <p class="text-gray-600">This is where the full article content will go.</p>
</section>
@endsection