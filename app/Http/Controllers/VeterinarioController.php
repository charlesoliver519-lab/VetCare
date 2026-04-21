<?php
namespace App\Http\Controllers;

use App\Models\Veterinario;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class VeterinarioController extends Controller
{
    public function index() {
        $veterinarios = Veterinario::with('user')->get();
        return view('veterinarios.index', compact('veterinarios'));
    }

    public function create() {
        return view('veterinarios.create');
    }

    public function store(Request $request) {
        $request->validate([
            'name'         => 'required|string|max:100',
            'email'        => 'required|email|unique:users',
            'password'     => 'required|min:8',
            'especialidad' => 'required|string|max:100',
            'telefono'     => 'nullable|string|max:20',
            'descripcion'  => 'nullable|string',
        ]);

        // Crea primero el usuario con rol veterinario
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'veterinario',
        ]);

        // Luego crea su perfil de veterinario
        Veterinario::create([
            'user_id'      => $user->id,
            'especialidad' => $request->especialidad,
            'telefono'     => $request->telefono,
            'descripcion'  => $request->descripcion,
        ]);

        return redirect()->route('veterinarios.index')->with('success', 'Veterinario creado correctamente.');
    }

    public function edit(Veterinario $veterinario) {
        return view('veterinarios.edit', compact('veterinario'));
    }

    public function update(Request $request, Veterinario $veterinario) {
        $request->validate([
            'especialidad' => 'required|string|max:100',
            'telefono'     => 'nullable|string|max:20',
            'descripcion'  => 'nullable|string',
        ]);

        $veterinario->update($request->only('especialidad', 'telefono', 'descripcion'));
        return redirect()->route('veterinarios.index')->with('success', 'Veterinario actualizado.');
    }

    public function destroy(Veterinario $veterinario) {
        $veterinario->user->delete(); // borra el user y en cascada el veterinario
        return redirect()->route('veterinarios.index')->with('success', 'Veterinario eliminado.');
    }
}