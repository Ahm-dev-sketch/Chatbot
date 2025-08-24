@extends('layouts.app')

@section('content')
<div class="flex items-center justify-center flex-1">
  <div class="w-full max-w-sm bg-gray-800 p-6 rounded">
    <h1 class="text-xl font-bold mb-4">Register</h1>
    <form id="registerForm" class="space-y-3">
      <input type="text" id="name" placeholder="Nama" class="w-full px-3 py-2 rounded bg-gray-700 border border-gray-600">
      <input type="email" id="email" placeholder="Email" class="w-full px-3 py-2 rounded bg-gray-700 border border-gray-600">
      <input type="password" id="password" placeholder="Password" class="w-full px-3 py-2 rounded bg-gray-700 border border-gray-600">
      <button class="w-full py-2 bg-blue-500 text-white font-bold rounded">Daftar</button>
    </form>
    <p class="mt-3 text-sm">Sudah punya akun? <a href="/login" class="text-green-400">Login</a></p>
  </div>
</div>

<script>
document.getElementById('registerForm').addEventListener('submit', async(e)=>{
  e.preventDefault();
  let name=document.getElementById('name').value;
  let email=document.getElementById('email').value;
  let password=document.getElementById('password').value;
  let res=await fetch('/api/register',{
    method:'POST',
    headers:{'Content-Type':'application/json','Accept':'application/json'},
    body:JSON.stringify({name,email,password})
  });
  let data=await res.json();
  if(res.ok){
    alert('Registrasi berhasil, silakan login.');
    window.location.href='/login';
  }else{
    alert(data.message||'Gagal registrasi');
  }
});
</script>
@endsection
