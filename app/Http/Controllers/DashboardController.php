<?php
namespace App\Http\Controllers;

use App\Models\Consulta;
use App\Models\Mascota;
use App\Models\Veterinario;

class DashboardController extends Controller
{
    public function admin() {
        $totalVeterinarios = Veterinario::count();
        $totalConsultas    = Consulta::count();
        $consultasPendientes = Consulta::where('estado', 'pendiente')->count();
        return view('dashboards.admin', compact('totalVeterinarios', 'totalConsultas', 'consultasPendientes'));
    }

    public function veterinario() {
        $user = auth()->user();
        $misConsultas   = $user->veterinario->consultas()->count();
        $pendientes     = $user->veterinario->consultas()->where('estado', 'pendiente')->count();
        $completadas    = $user->veterinario->consultas()->where('estado', 'completada')->count();
        return view('dashboards.veterinario', compact('misConsultas', 'pendientes', 'completadas'));
    }

    public function dueno() {
        $user = auth()->user();
        $misMascotas  = $user->mascotas()->count();
        $misConsultas = Consulta::whereIn('mascota_id', $user->mascotas()->pluck('id'))->count();
        $pendientes   = Consulta::whereIn('mascota_id', $user->mascotas()->pluck('id'))
                            ->where('estado', 'pendiente')->count();
        return view('dashboards.dueno', compact('misMascotas', 'misConsultas', 'pendientes'));
    }
}