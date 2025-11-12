@extends('layouts.app')

@section('content')
<div class="bg-white shadow-2xl rounded-2xl p-10 border border-blue-200">
    <h1 class="text-4xl font-bold text-blue-800 mb-3">👋 Bienvenido, {{ Auth::user()->name }}</h1>
    <p class="text-gray-700 text-lg mb-8">
        Administra de forma sencilla tus <strong>Doctores</strong>, <strong>Pacientes</strong> y <strong>Citas Médicas</strong>.
    </p>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <!-- Doctores -->
        <a href="{{ route('doctores.index') }}"
           class="bg-gradient-to-br from-blue-600 to-blue-800 text-white p-8 rounded-xl text-center shadow-lg transform hover:scale-105 transition duration-300 ease-in-out">
            <div class="text-6xl mb-3">👨‍⚕️</div>
            <h2 class="text-2xl font-semibold">Doctores</h2>
            <p class="text-sm text-blue-200 mt-1">Gestión de médicos y especialidades</p>
        </a>

        <!-- Pacientes -->
        <a href="{{ route('pacientes.index') }}"
           class="bg-gradient-to-br from-green-500 to-green-700 text-white p-8 rounded-xl text-center shadow-lg transform hover:scale-105 transition duration-300 ease-in-out">
            <div class="text-6xl mb-3">🧍‍♂️</div>
            <h2 class="text-2xl font-semibold">Pacientes</h2>
            <p class="text-sm text-green-200 mt-1">Historiales y contactos</p>
        </a>

        <!-- Citas -->
        <a href="{{ route('citas.index') }}"
           class="bg-gradient-to-br from-yellow-400 to-yellow-600 text-white p-8 rounded-xl text-center shadow-lg transform hover:scale-105 transition duration-300 ease-in-out">
            <div class="text-6xl mb-3">📅</div>
            <h2 class="text-2xl font-semibold">Citas Médicas</h2>
            <p class="text-sm text-yellow-200 mt-1">Agenda, horarios y diagnósticos</p>
        </a>
    </div>
</div>
@endsection
