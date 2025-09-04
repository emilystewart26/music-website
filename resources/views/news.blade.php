@extends('layouts.app')

@section('title', 'Harmony Music - News')

@section('content')
<section class="max-w-7xl mx-auto py-16 px-6">
  <h2 class="text-3xl font-bold mb-8 text-center">Latest News</h2>

  <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
    @foreach ($news as $item)
      <div class="bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition">
        <p class="text-sm text-gray-500 mb-2">{{ \Carbon\Carbon::parse($item['date'])->format('j F Y') }}</p>
        <h3 class="text-xl font-semibold text-yellow-500 mb-2">{{ $item['title'] }}</h3>
        <p class="text-gray-700 mb-4">{{ $item['excerpt'] }}</p>
        <a href="{{ url('/news/' . $item['slug']) }}" class="text-yellow-600 font-semibold hover:underline">
  Read More →
</a>
      </div>
    @endforeach
  </div>
</section>
@endsection