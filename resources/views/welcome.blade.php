@extends('layouts.app')

@section('content')
<div class="flex flex-col items-center justify-center flex-1 text-center p-6">
  <h1 class="text-4xl font-extrabold mb-4">Selamat Datang 👋</h1>
  <p class="text-gray-300 mb-6 max-w-md">
    Aplikasi chatbot berbasis <strong>Laravel</strong> & <strong>Gemini AI</strong>.
    Login atau Register untuk mulai ngobrol dengan AI.
  </p>
  <div class="flex gap-4">
    <a href="/login" class="px-5 py-2 bg-green-500 text-black rounded font-bold hover:bg-green-400">Login</a>
    <a href="/register" class="px-5 py-2 bg-blue-500 text-white rounded font-bold hover:bg-blue-400">Register</a>
  </div>
</div>
@endsection
