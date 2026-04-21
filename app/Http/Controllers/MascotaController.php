<?php
namespace App\Http\Controllers;

use App\Models\Mascota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class MascotaController extends Controller
{
    use AuthorizesRequests;
    // Listar mascotas del dueño autenticado
    public function index() {
        $mascotas = auth()->user()->mascotas;
        return view('mascotas.index', compact('mascotas'));
    }

    // Mostrar formulario para crear
    public function create() {
        return view('mascotas.create');
    }

    // Guardar mascota nueva
    public function store(Request $request) {
        $data = $request->validate([
            'nombre'  => 'required|string|max:100',
            'especie' => 'required|string|max:50',
            'raza'    => 'nullable|string|max:100',
            'edad'    => 'nullable|integer|min:0|max:50',
            'sexo'    => 'nullable|in:macho,hembra',
            'foto'    => 'nullable|image|max:2048',
        ]);

        $data['user_id'] = auth()->id();

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('mascotas', 'public');
        }

        Mascota::create($data);
        return redirect()->route('dueno.mascotas.index')->with('success', 'Mascota registrada correctamente.');
    }

    // Ver detalle de una mascota
    public function show(Mascota $mascota) {
        $this->authorize('view', $mascota);
        return view('mascotas.show', compact('mascota'));
    }

    // Formulario editar
    public function edit(Mascota $mascota) {
        $this->authorize('update', $mascota);
        return view('mascotas.edit', compact('mascota'));
    }

    // Guardar cambios
    public function update(Request $request, Mascota $mascota) {
        $this->authorize('update', $mascota);

        $data = $request->validate([
            'nombre'  => 'required|string|max:100',
            'especie' => 'required|string|max:50',
            'raza'    => 'nullable|string|max:100',
            'edad'    => 'nullable|integer|min:0|max:50',
            'sexo'    => 'nullable|in:macho,hembra',
            'foto'    => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            if ($mascota->foto) Storage::disk('public')->delete($mascota->foto);
            $data['foto'] = $request->file('foto')->store('mascotas', 'public');
        }

        $mascota->update($data);
        return redirect()->route('dueno.mascotas.index')->with('success', 'Mascota actualizada.');
    }

    // Eliminar mascota
    public function destroy(Mascota $mascota) {
        $this->authorize('delete', $mascota);
        if ($mascota->foto) Storage::disk('public')->delete($mascota->foto);
        $mascota->delete();
        return redirect()->route('dueno.mascotas.index')->with('success', 'Mascota eliminada.');
    }
}