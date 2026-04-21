<?php
namespace App\Http\Controllers;

use App\Models\Consulta;
use App\Models\Mascota;
use App\Models\Veterinario;
use Illuminate\Http\Request;
use App\Mail\ConsultaConfirmada;
use Illuminate\Support\Facades\Mail;


class ConsultaController extends Controller
{
    public function index() {
        $user = auth()->user();

        if ($user->role === 'admin') {
            $consultas = Consulta::with(['mascota', 'veterinario.user'])->latest()->get();
        } elseif ($user->role === 'veterinario') {
            $consultas = $user->veterinario->consultas()->with('mascota')->latest()->get();
        } else {
            // Dueño: consultas de todas sus mascotas
           $mascotaIds = $user->mascotas()->pluck('id'); // usa () para llamar la relación como query
           $consultas = Consulta::whereIn('mascota_id', $mascotaIds)
                   ->with(['veterinario.user', 'mascota'])->latest()->get();
        }

        return view('consultas.index', compact('consultas'));
    }

    public function create() {
        $mascotas     = auth()->user()->mascotas;
        $veterinarios = Veterinario::with('user')->get();
        return view('consultas.create', compact('mascotas', 'veterinarios'));
    }

    public function store(Request $request) {
        $request->validate([
            'mascota_id'     => 'required|exists:mascotas,id',
            'veterinario_id' => 'required|exists:veterinarios,id',
            'fecha_hora'     => 'required|date|after:now',
            'motivo'         => 'required|string|max:255',  
        ]);

        $consulta = Consulta::create($request->only('mascota_id', 'veterinario_id', 'fecha_hora', 'motivo'));

        // Cargar relaciones necesarias para el correo
        $consulta->load(['mascota.dueno', 'veterinario.user']);

         Mail::to($consulta->mascota->dueno->email)
        ->send(new ConsultaConfirmada($consulta));

        return redirect()->route('dueno.consultas.index')->with('success', 'Consulta solicitada. Te enviamos un correo de confirmación.');
    }

    public function show(Consulta $consulta) {
        $consulta->load(['mascota', 'veterinario.user', 'receta']);
        return view('consultas.show', compact('consulta'));
    }

    public function edit(Consulta $consulta) {
        return view('consultas.edit', compact('consulta'));
    }

    // Solo el veterinario actualiza el estado y notas
    public function update(Request $request, Consulta $consulta) {
        $request->validate([
            'estado' => 'required|in:pendiente,en_curso,completada,cancelada',
            'notas'  => 'nullable|string',
        ]);

        $consulta->update($request->only('estado', 'notas'));
        return redirect()->route('veterinario.consultas.show', $consulta)->with('success', 'Consulta actualizada.');
    }

    public function destroy(Consulta $consulta) {
        $consulta->delete();
        $role = auth()->user()->role;
        $prefix = $role === 'admin' ? 'admin' : 'dueno';
        return redirect()->route("{$prefix}.consultas.index")->with('success', 'Consulta cancelada.');
    }
}