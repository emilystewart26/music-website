<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Harmony Music Shop')</title>
  @vite('resources/css/app.css')
</head>
<body class="font-sans bg-gray-50 text-gray-800">

  <!-- Navbar -->
  <nav class="bg-gray-900 text-white sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 flex justify-between items-center h-16">
      <div class="text-2xl font-bold">🎵 Harmony Music</div>
      <ul class="flex space-x-6">
        <li><a href="{{ url('/') }}" class="hover:text-yellow-400">Home</a></li>
        <li><a href="{{ url('/shop') }}" class="hover:text-yellow-400">Shop</a></li>
        <li><a href="{{ url('/news') }}" class="hover:text-yellow-400">News</a></li>
        <li><a href="{{ url('/contact') }}" class="hover:text-yellow-400">Contact</a></li>
      </ul>
    </div>
  </nav>

  <!-- Page Content -->
  <main>
    @yield('content')
  </main>

  <!-- Footer -->
  <footer class="bg-gray-900 text-gray-400 text-center py-6 mt-16">
    <p>&copy; {{ date('Y') }} Harmony Music Shop | Made with ❤️ in Laravel</p>
    <p class="mt-2">
      <a href="#" class="hover:text-yellow-400">Privacy Policy</a> | 
      <a href="#" class="hover:text-yellow-400">Terms</a>
    </p>
  </footer>

</body>
</html>