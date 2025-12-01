<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;

use Illuminate\Http\Request;
use App\Models\MascotaAdopcion;
use App\Models\solicitudAdopcion;
use Carbon\Carbon;


class MascotaAdopcionController extends Controller
{
     public function create()
    {
        return view('mascotaAdopcion.create');
    }

    public function store(Request $request)
{
    $request->validate([
        'foto' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        'nombre' => 'required|string',
        'especie' => 'required|string',
        'raza' => 'required|string',
        'edad' => 'required|string',
        'sexo' => 'required|string',
        'estado_salud' => 'required|string',
        'fecha_registro' => 'required|date',
        'estado_adopcion' => 'required|string',
        'descripcion' => 'nullable|string',
    ],
    [
        '*.required' => 'Llene todos los campos.',
    ]);



    
    if ($request->hasFile('foto')) {
        $rutaImagen = $request->file('foto')->store('mascotas', 'public');
    } else {
        return back()->with('error', 'No se cargó la imagen correctamente.');
    }
    if ($request->especie === 'Felino') {
    $request->merge(['raza' => 'Mestizo']);
}
$datosParaGuardar = ['foto' => $rutaImagen, 
        'fecha_registro' => Carbon::today(),
        'usuario_id' => Auth::id(),

        'nombre' => $request->nombre,
        'especie' => $request->especie,
        'raza' => $request->raza,
        'edad' => $request->edad,
        'sexo' => $request->sexo,
        'estado_salud' => $request->estado_salud,
        'estado_adopcion' => $request->estado_adopcion,
        'descripcion' => $request->descripcion,
];

    MascotaAdopcion::create($datosParaGuardar);
    return redirect()->route('mascotaAdopcion.create')->with('success', 'Mascota registrada con éxito.');
}

public function index()
{
    $mascotas = MascotaAdopcion::all();
    return view('mascotaAdopcion.Adopta', compact('mascotas'));
}
public function show($id)
{
    $mascota = MascotaAdopcion::with('solicitudes')->findOrFail($id);   
     $solicitudes = [];
    if (auth()->check() && strtolower(auth()->user()->tipo_usuario === 'refugio') ){
        $solicitudes = $mascota->solicitudes;
    }
    return view('mascotaAdopcion.detalle', compact('mascota', 'solicitudes'));
}

public function misMascotas()
{
    $usuarioId = Auth::id();
    $mascotas = MascotaAdopcion::where('usuario_id', $usuarioId)->get();

    return view('mascotaAdopcion.misMascotas', compact('mascotas'));
}




}