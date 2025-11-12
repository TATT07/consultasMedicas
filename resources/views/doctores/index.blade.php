@extends('layouts.app')

@section('content')
<div class="container mx-auto mt-8">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-2xl font-bold text-blue-700">👨‍⚕️ Doctores Registrados</h2>
        <div>
            <a href="{{ route('doctores.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">➕ Nuevo</a>
            <a href="{{ route('doctores.pdf') }}" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded">📄 PDF</a>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-800 px-4 py-2 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <table class="min-w-full bg-white rounded-lg shadow overflow-hidden">
        <thead class="bg-blue-600 text-white">
            <tr>
                <th class="py-2 px-3">Foto</th>
                <th class="py-2 px-3">Nombre</th>
                <th class="py-2 px-3">Especialidad</th>
                <th class="py-2 px-3">Email</th>
                <th class="py-2 px-3">Teléfono</th>
                <th class="py-2 px-3">Horario</th>
                <th class="py-2 px-3">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($doctores as $doctor)
                <tr class="border-b hover:bg-gray-50">
                    <td class="py-2 px-3 text-center">
                        @if ($doctor->foto)
                            <img src="{{ asset('storage/'.$doctor->foto) }}" alt="Foto" class="w-16 h-16 rounded-full mx-auto">
                        @else
                            <span class="text-gray-500 italic">Sin foto</span>
                        @endif
                    </td>
                    <td class="py-2 px-3">{{ $doctor->nombre }}</td>
                    <td class="py-2 px-3">{{ $doctor->especialidad }}</td>
                    <td class="py-2 px-3">{{ $doctor->email }}</td>
                    <td class="py-2 px-3">{{ $doctor->telefono }}</td>
                    <td class="py-2 px-3">{{ $doctor->horario }}</td>
                    <td class="py-2 px-3 space-x-2">
                        <a href="{{ route('doctores.edit', $doctor) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-2 py-1 rounded">✏️</a>
                        <form action="{{ route('doctores.destroy', $doctor) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('¿Eliminar doctor?')" class="bg-red-600 hover:bg-red-700 text-white px-2 py-1 rounded">🗑️</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
