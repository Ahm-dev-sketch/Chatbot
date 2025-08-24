@extends('layouts.app')

@section('content')
<div class="flex items-center justify-center flex-1">
  <div class="w-full max-w-sm bg-gray-800 p-6 rounded">
    <h1 class="text-xl font-bold mb-4">Login</h1>
    <form id="loginForm" class="space-y-3">
      <input type="email" id="email" placeholder="Email" class="w-full px-3 py-2 rounded bg-gray-700 border border-gray-600">
      <input type="password" id="password" placeholder="Password" class="w-full px-3 py-2 rounded bg-gray-700 border border-gray-600">
      <button class="w-full py-2 bg-green-500 text-black font-bold rounded">Login</button>
    </form>
    <p class="mt-3 text-sm">Belum punya akun? <a href="/register" class="text-green-400">Daftar</a></p>
  </div>
</div>

<script>
document.getElementById('loginForm').addEventListener('submit', async(e)=>{
  e.preventDefault();
  let email=document.getElementById('email').value;
  let password=document.getElementById('password').value;
  let res=await fetch('/api/login',{
    method:'POST',
    headers:{'Content-Type':'application/json','Accept':'application/json'},
    body:JSON.stringify({email,password})
  });
  let data=await res.json();
  if(res.ok){
    localStorage.setItem('token', data.token);
    window.location.href='/chat';
  }else{
    alert(data.message||'Login gagal');
  }
});
</script>
@endsection
