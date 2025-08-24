<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $title ?? 'Chatbot App' }}</title>
  @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-gray-900 text-white min-h-screen flex flex-col">

  <!-- Navbar -->
  <nav class="bg-gray-800 border-b border-gray-700 p-4 flex justify-between items-center">
    <a href="/" class="font-bold text-lg text-green-400">🤖 Chatbot</a>
    <div class="flex gap-4">
      <a href="/chat" class="hover:text-green-400">Chat</a>
      <a href="/login" class="hover:text-green-400">Login</a>
      <a href="/register" class="hover:text-blue-400">Register</a>
      <button id="logoutBtn" class="hover:text-red-400">Logout</button>
    </div>
  </nav>

  <!-- Content -->
  <main class="flex-1 flex flex-col">
    @yield('content')
  </main>

  <!-- Footer (sembunyi kalau di /chat) -->
  @unless (request()->is('chat'))
  <footer class="bg-gray-800 text-gray-400 text-sm p-4 text-center">
    &copy; {{ date('Y') }} Chatbot App • Laravel + Gemini
  </footer>
  @endunless

</body>
</html>
