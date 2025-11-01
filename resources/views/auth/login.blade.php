@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center relative overflow-hidden bg-gradient-to-br from-gray-900 via-gray-800 to-gray-700 px-4">

    {{-- Animated Particles Background --}}
    <canvas id="particles" class="absolute inset-0 w-full h-full"></canvas>

    <div class="relative w-full max-w-md bg-white/10 backdrop-blur-lg border border-white/20 rounded-3xl shadow-2xl p-8 animate-fade-in z-10">
        <h2 class="text-3xl font-bold text-center text-red-500 mb-6">Login to MyFilm</h2>

        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <div>
                <x-input-label for="email" :value="__('Email')" class="text-gray-200"/>
                <x-text-input id="email" class="block mt-1 w-full rounded-xl border border-gray-600 bg-gray-800 text-white placeholder-gray-400 focus:border-red-400 focus:ring-red-400 transition-all duration-300" type="email" name="email" :value="old('email')" placeholder="you@example.com" required autofocus/>
                <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-400"/>
            </div>

            <div>
                <x-input-label for="password" :value="__('Password')" class="text-gray-200"/>
                <x-text-input id="password" class="block mt-1 w-full rounded-xl border border-gray-600 bg-gray-800 text-white placeholder-gray-400 focus:border-red-400 focus:ring-red-400 transition-all duration-300" type="password" name="password" placeholder="••••••••" required/>
                <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-400"/>
            </div>

            <div class="flex items-center justify-between">
                <label class="flex items-center text-gray-300">
                    <input id="remember_me" type="checkbox" name="remember" class="rounded border-gray-400 text-red-500 focus:ring-red-500">
                    <span class="ml-2 text-sm">Remember me</span>
                </label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-sm text-red-400 hover:text-red-500">Forgot password?</a>
                @endif
            </div>

            <x-primary-button class="w-full py-2 rounded-xl bg-gradient-to-r from-red-500 to-pink-500 hover:from-pink-500 hover:to-red-500 transition-all font-semibold text-white">
                {{ __('Login') }}
            </x-primary-button>

            <p class="text-center text-gray-300 mt-4">Don't have an account? <a href="{{ route('register') }}" class="text-red-400 hover:text-red-500 font-semibold">Register</a></p>
        </form>
    </div>
</div>

{{-- Particle Script --}}
<script>
const canvas = document.getElementById('particles');
const ctx = canvas.getContext('2d');
canvas.width = window.innerWidth;
canvas.height = window.innerHeight;

const particlesArray = [];
const colors = ['#FF4C4C','#FF6F61','#FF85A2','#FFB3B3'];

class Particle {
    constructor(){
        this.x = Math.random() * canvas.width;
        this.y = Math.random() * canvas.height;
        this.size = Math.random() * 3 + 1;
        this.speedX = Math.random() * 1 - 0.5;
        this.speedY = Math.random() * 1 - 0.5;
        this.color = colors[Math.floor(Math.random() * colors.length)];
    }
    update(){
        this.x += this.speedX;
        this.y += this.speedY;

        if(this.x < 0 || this.x > canvas.width) this.speedX *= -1;
        if(this.y < 0 || this.y > canvas.height) this.speedY *= -1;
    }
    draw(){
        ctx.fillStyle = this.color;
        ctx.beginPath();
        ctx.arc(this.x,this.y,this.size,0,Math.PI*2);
        ctx.fill();
    }
}

function init(){
    for(let i=0;i<100;i++){
        particlesArray.push(new Particle());
    }
}
function animate(){
    ctx.clearRect(0,0,canvas.width,canvas.height);
    particlesArray.forEach(p=>{p.update();p.draw();});
    requestAnimationFrame(animate);
}

init();
animate();
</script>

<style>
@keyframes fadeIn { from {opacity:0; transform: translateY(20px);} to {opacity:1; transform: translateY(0);} }
.animate-fade-in { animation: fadeIn 0.8s ease forwards; }
</style>
@endsection
