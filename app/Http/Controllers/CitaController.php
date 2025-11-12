<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\Doctor;
use App\Models\Paciente;
use Illuminate\Http\Request;

class CitaController extends Controller
{
    public function index()
    {
        $citas = Cita::with(['doctor', 'paciente'])->orderBy('fecha', 'asc')->get();
        return view('citas.index', compact('citas'));
    }

    public function create()
    {
        $doctores = Doctor::all();
        $pacientes = Paciente::all();
        return view('citas.create', compact('doctores', 'pacientes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'paciente_id' => 'required|exists:pacientes,id',
            'doctor_id' => 'required|exists:doctores,id',
            'fecha' => 'required|date',
            'hora' => 'required',
            'estado' => 'required|string|max:50',
            'diagnostico' => 'nullable|string',
            'receta' => 'nullable|string',
        ]);

        Cita::create($validated);
        return redirect()->route('citas.index')->with('success', 'Cita registrada correctamente.');
    }

    public function edit(Cita $cita)
    {
        $doctores = Doctor::all();
        $pacientes = Paciente::all();
        return view('citas.edit', compact('cita', 'doctores', 'pacientes'));
    }

    public function update(Request $request, Cita $cita)
    {
        $validated = $request->validate([
            'paciente_id' => 'required|exists:pacientes,id',
            'doctor_id' => 'required|exists:doctores,id',
            'fecha' => 'required|date',
            'hora' => 'required',
            'estado' => 'required|string|max:50',
            'diagnostico' => 'nullable|string',
            'receta' => 'nullable|string',
        ]);

        $cita->update($validated);
        return redirect()->route('citas.index')->with('success', 'Cita actualizada correctamente.');
    }

    public function destroy(Cita $cita)
    {
        $cita->delete();
        return redirect()->route('citas.index')->with('success', 'Cita eliminada correctamente.');
    }
}
