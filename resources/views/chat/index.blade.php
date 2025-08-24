@extends('layouts.app')

@section('content')
<div id="chatApp" class="grid grid-cols-[250px_1fr] h-screen">

  <!-- Sidebar -->
  <aside class="bg-gray-800 border-r border-gray-700 flex flex-col">
    <!-- Header Sidebar -->
    <div class="p-4 border-b border-gray-700">
      <h2 class="text-lg font-bold text-cyan-400">Chatbot App</h2>
    </div>

    <!-- Daftar Chat -->
    <nav class="flex-1 overflow-y-auto p-2 space-y-2">
      <button class="w-full text-left px-3 py-2 rounded-lg bg-gray-700 hover:bg-cyan-600 transition">
        + Chat Baru
      </button>
      <div class="mt-4 space-y-1">
        <p class="text-xs text-gray-400 uppercase">Riwayat</p>
        <a href="#" class="block px-3 py-2 rounded-md hover:bg-gray-700 transition">Chat #1</a>
        <a href="#" class="block px-3 py-2 rounded-md hover:bg-gray-700 transition">Chat #2</a>
      </div>
    </nav>

    <!-- Footer Sidebar -->
    <div class="p-4 border-t border-gray-700 text-sm text-gray-400">
      👤 {{ auth()->user()->name ?? 'Guest' }}
    </div>
  </aside>

  <!-- Chat Area -->
  <section class="flex flex-col bg-gray-900">
    <!-- Header Chat -->
    <header class="p-4 border-b border-gray-700 flex items-center justify-between">
      <h3 class="text-lg font-semibold text-white">Obrolan Aktif</h3>
      <button class="text-sm text-gray-400 hover:text-cyan-400 transition">Detail</button>
    </header>

    <!-- Pesan Chat -->
    <div id="messages" class="flex-1 overflow-y-auto p-4 space-y-4">
      <!-- Contoh Pesan Bot -->
      <div class="flex justify-start">
        <div class="bg-gray-700 px-4 py-2 rounded-2xl max-w-md">
          Halo! 👋 Ada yang bisa saya bantu?
        </div>
      </div>

      <!-- Contoh Pesan User -->
      <div class="flex justify-end">
        <div class="bg-cyan-600 px-4 py-2 rounded-2xl max-w-md">
          Hai, saya mau tanya sesuatu
        </div>
      </div>
    </div>

    <!-- Input Chat -->
    <form id="chatForm" class="p-4 border-t border-gray-700 flex gap-2">
      <input type="text" placeholder="Ketik pesan..."
             class="flex-1 px-4 py-2 rounded-lg bg-gray-800 text-white focus:outline-none focus:ring-2 focus:ring-cyan-500" />
      <button type="submit"
              class="px-4 py-2 bg-cyan-600 rounded-lg hover:bg-cyan-500 transition">
        Kirim
      </button>
    </form>
  </section>
</div>
@endsection
