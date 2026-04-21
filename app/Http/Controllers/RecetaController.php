<?php
namespace App\Http\Controllers;

use App\Models\Receta;
use App\Models\Consulta;
use Illuminate\Http\Request;
use App\Mail\RecetaCreada;
use Illuminate\Support\Facades\Mail;


class RecetaController extends Controller
{
    public function create(Consulta $consulta) {
        return view('recetas.create', compact('consulta'));
    }

    public function store(Request $request) {
        $request->validate([
            'consulta_id'   => 'required|exists:consultas,id',
            'medicamentos'  => 'required|string',
            'instrucciones' => 'required|string',
            'fecha'         => 'required|date',
        ]);

        $receta = Receta::create($request->only('consulta_id', 'medicamentos', 'instrucciones', 'fecha'));

        // Cargar relaciones necesarias para el correo
        $receta->load(['consulta.mascota.dueno', 'consulta.veterinario.user']);

         // Enviar correo al dueño
        Mail::to($receta->consulta->mascota->dueno->email)
           ->send(new RecetaCreada($receta));


        return redirect()->route('veterinario.consultas.show', $request->consulta_id)
               ->with('success', 'Receta creada correctamente.Se notificó al dueño.');
    }

    public function show(Receta $receta) {
        $receta->load('consulta.mascota');
        return view('recetas.show', compact('receta'));
    }
}