@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto bg-white p-6 mt-8 rounded-lg shadow">
    <h2 class="text-2xl font-bold mb-4 text-blue-700">👨‍⚕️ Detalles del Doctor</h2>

    <div class="space-y-3">
        @if($doctor->foto)
            <img src="{{ asset('storage/'.$doctor->foto) }}" alt="Foto" class="w-32 h-32 rounded-full mx-auto mb-4">
        @endif

        <p><strong>Nombre:</strong> {{ $doctor->nombre }}</p>
        <p><strong>Especialidad:</strong> {{ $doctor->especialidad }}</p>
        <p><strong>Email:</strong> {{ $doctor->email }}</p>
        <p><strong>Teléfono:</strong> {{ $doctor->telefono ?? 'No especificado' }}</p>
        <p><strong>Horario:</strong> {{ $doctor->horario ?? 'No definido' }}</p>
    </div>

    <div class="flex justify-end mt-4 space-x-3">
        <a href="{{ route('doctores.index') }}" class="bg-gray-300 hover:bg-gray-400 text-black px-4 py-2 rounded">⬅ Volver</a>
        <a href="{{ route('doctores.edit', $doctor) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded">✏️ Editar</a>
    </div>
</div>
@endsection
