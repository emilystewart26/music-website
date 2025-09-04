@extends('layouts.app')

@section('title', 'Harmony Music')

@section('content')

  <!-- Hero Section -->
  <section class="relative bg-cover bg-center h-[80vh] flex items-center justify-center text-center text-white" 
    style="background-image: url('https://images.unsplash.com/photo-1511376777868-611b54f68947?auto=format&fit=crop&w=1400&q=80');">
    <div class="bg-black bg-opacity-50 p-8 rounded-xl">
      <h1 class="text-4xl md:text-6xl font-bold mb-4 drop-shadow-lg">Your Sound. Your Shop.</h1>
      <p class="text-lg md:text-xl mb-6">Instruments, lessons, and everything you need to make music.</p>
      <a href="{{ url('/shop') }}" class="bg-yellow-500 hover:bg-yellow-600 text-white font-semibold py-3 px-6 rounded-lg transition">
        Browse Collection
      </a>
    </div>
  </section>

  <!-- Features Section -->
  <section class="max-w-7xl mx-auto py-16 px-6 grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
    <div class="bg-white rounded-xl shadow-md p-8 text-center hover:shadow-lg transition transform hover:-translate-y-1">
      <h3 class="text-2xl font-bold text-yellow-500 mb-3">🎸 Quality Instruments</h3>
      <p>Find guitars, keyboards, drums, and more from top brands.</p>
    </div>
    <div class="bg-white rounded-xl shadow-md p-8 text-center hover:shadow-lg transition transform hover:-translate-y-1">
      <h3 class="text-2xl font-bold text-yellow-500 mb-3">🎶 Music Lessons</h3>
      <p>Learn from experienced teachers in-person or online.</p>
    </div>
    <div class="bg-white rounded-xl shadow-md p-8 text-center hover:shadow-lg transition transform hover:-translate-y-1">
      <h3 class="text-2xl font-bold text-yellow-500 mb-3">🛒 Easy Shopping</h3>
      <p>Fast checkout, secure payment, and quick delivery.</p>
    </div>
  </section>

@endsection