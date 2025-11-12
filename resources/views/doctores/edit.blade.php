@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto bg-white p-8 mt-10 rounded-xl shadow-xl border border-gray-200">
    <h2 class="text-3xl font-extrabold mb-6 text-blue-700 text-center">✏️ Editar Información del Doctor</h2>

    <form action="{{ route('doctores.update', $doctor->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf
        @method('PUT')

        {{-- Nombre --}}
        <div>
            <label class="block font-semibold text-gray-700 mb-1">Nombre *</label>
            <input type="text" name="nombre" 
                   value="{{ old('nombre', $doctor->nombre) }}" 
                   class="w-full border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-blue-200 focus:border-blue-400 p-2.5"
                   placeholder="Ej. Carlos López" required>
        </div>

        {{-- Especialidad --}}
        <div>
            <label class="block font-semibold text-gray-700 mb-1">Especialidad *</label>
            <select name="especialidad" 
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-blue-200 focus:border-blue-400 p-2.5"
                    required>
                <option value="">Seleccione una especialidad...</option>
                @php
                    $especialidades = [
                        'Cardiólogo', 'Cirujano', 'Pediatra', 'Dermatólogo',
                        'Ginecólogo', 'Neurólogo', 'Psiquiatra', 'Traumatólogo',
                        'Oftalmólogo', 'Dentista', 'Médico General'
                    ];
                @endphp
                @foreach($especialidades as $esp)
                    <option value="{{ $esp }}" {{ old('especialidad', $doctor->especialidad) == $esp ? 'selected' : '' }}>
                        {{ $esp }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Correo --}}
        <div>
            <label class="block font-semibold text-gray-700 mb-1">Correo Electrónico *</label>
            <input type="email" name="email"
                   value="{{ old('email', $doctor->email) }}"
                   class="w-full border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-blue-200 focus:border-blue-400 p-2.5"
                   placeholder="ejemplo@correo.com" required>
        </div>

        {{-- Teléfono --}}
        <div>
            <label class="block font-semibold text-gray-700 mb-1">Teléfono</label>
            <input type="text" name="telefono"
                   value="{{ old('telefono', $doctor->telefono) }}"
                   class="w-full border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-blue-200 focus:border-blue-400 p-2.5"
                   placeholder="Ej. 3001234567">
        </div>

        {{-- Horario --}}
        <div>
            <label class="block font-semibold text-gray-700 mb-1">Horario *</label>
            <select name="horario"
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-blue-200 focus:border-blue-400 p-2.5"
                    required>
                <option value="">Seleccione un horario...</option>
                @php
                    $horarios = [
                        '7:00 am - 1:00 pm',
                        '8:00 am - 2:00 pm',
                        '9:00 am - 3:00 pm',
                        '10:00 am - 4:00 pm',
                        '1:00 pm - 7:00 pm',
                        '2:00 pm - 8:00 pm'
                    ];
                @endphp
                @foreach($horarios as $h)
                    <option value="{{ $h }}" {{ old('horario', $doctor->horario) == $h ? 'selected' : '' }}>
                        {{ $h }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Foto --}}
        <div>
            <label class="block font-semibold text-gray-700 mb-1">Foto del Doctor</label>
            <input type="file" name="foto" accept="image/*" 
                   class="w-full border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-blue-200 focus:border-blue-400 p-2.5"
                   onchange="previewImage(event)">
            
            @if($doctor->foto)
                <p class="text-sm text-gray-500 mt-1">Foto actual:</p>
                <img src="{{ asset('storage/'.$doctor->foto) }}" 
                     alt="Foto actual" 
                     class="w-28 h-28 mt-2 rounded-full shadow-md border border-gray-200 object-cover">
            @endif

            {{-- Preview temporal --}}
            <img id="preview" class="hidden w-28 h-28 mt-3 rounded-full shadow-md border border-gray-200 object-cover">
        </div>

        {{-- Botones --}}
        <div class="flex justify-end space-x-4 pt-4">
            <a href="{{ route('doctores.index') }}"
               class="bg-gray-400 hover:bg-gray-500 text-white px-4 py-2 rounded-lg shadow">⬅ Volver</a>

            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg shadow">
                💾 Actualizar Doctor
            </button>
        </div>
    </form>
</div>

{{-- Script para vista previa de imagen --}}
<script>
    function previewImage(event) {
        const reader = new FileReader();
        reader.onload = function(){
            const output = document.getElementById('preview');
            output.src = reader.result;
            output.classList.remove('hidden');
        };
        reader.readAsDataURL(event.target.files[0]);
    }
</script>
@endsection
