<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\solicitudAdopcion;
use App\Models\MascotaAdopcion;



class SolicitudAdopcionController extends Controller
{
    
    public function create($id)
    {
        $mascota = MascotaAdopcion::findOrFail($id);
        return view('mascotaAdopcion.form', compact('mascota'));
    }

   
    public function store(Request $request)
{
    $request->validate([
        'mascota_id' => 'required|exists:mascota_adopcion,ID_mascota_adop',
        'motivo'     => 'required|string',
        'Nombre'     => 'required|string',
        'DUI'        => 'required|string',
        'edad'       => 'required|integer|min:18|max:80',
        'telefono'   => 'required|string',
        'direccion'  => 'required|string',
        'tipo_casa'  => 'required|string',
        'personas_casa' => 'required|integer',
        'personas_enteradas' => 'required|string',
        'mascotas_casa' => 'required|string',
        'visitas'    => 'required|string',
        
    ]);

    SolicitudAdopcion::create([  
        'usuario_id' => Auth::id(),
        'mascota_id' => $request->mascota_id,
        'motivo'     => $request->motivo,
        'Nombre'     => $request->Nombre,
        'DUI'        => $request->DUI,
        'edad'       => $request->edad,
        'telefono'   => $request->telefono,
        'direccion'  => $request->direccion,
        'tipo_casa'  => $request->tipo_casa,
        'personas_casa' => $request->personas_casa,
        'personas_enteradas' => $request->personas_enteradas,
        'mascotas_casa' => $request->mascotas_casa,
        'visitas'    => $request->visitas,
        'estado' =>'pendiente'
    ]);

    return redirect()->route('adopta.index')->with('success', True);
}



    
    public function index()
    {
        $usuarioRefugio = Auth::id();

        $solicitudes = solicitudAdopcion::whereHas('mascota', function ($query) use ($usuarioRefugio) {
            $query->where('usuario_id', $usuarioRefugio); 
        })->with(['usuario', 'mascota'])->get();

        return view('adopciones.index', compact('solicitudes'));
    }

    public function solicitudesPorMascota($mascotaId)
{
    $mascota = MascotaAdopcion::findOrFail($mascotaId);

    
    if($mascota->usuario_id != Auth::id()){
        abort(403);
    }

    $solicitudes = solicitudAdopcion::where('mascota_id', $mascotaId)->with('usuario')->get();

    return view('mascotaAdopcion.solicitudes', compact('solicitudes', 'mascota'));
}


public function ver($id)
{
    $solicitud = solicitudAdopcion::with('usuario', 'mascota')->findOrFail($id);

    
    if($solicitud->mascota->usuario_id != Auth::id()){
        abort(403);
    }

    return view('mascotaAdopcion.detalleSolicitu', compact('solicitud'));
}


public function actualizarEstado(Request $request, $id, $estado)
{
   
    $solicitud = SolicitudAdopcion::with('mascota')->findOrFail($id);
    $mascota = $solicitud->mascota;

    
    if ($mascota->estado_adopcion === 'adoptada') {
        return redirect()->route('solicitudes.ver', $solicitud->id)
                         ->with('error', 'La mascota ya ha sido adoptada y no se pueden procesar más solicitudes.');
    }

    
    if ($estado === 'aceptada') {
        
        $solicitudAceptadaExistente = SolicitudAdopcion::where('mascota_id', $mascota->ID_mascota_adop)
                                                    ->where('estado', 'aceptada')
                                                    ->exists();
                                                    
        if ($solicitudAceptadaExistente) {
             return redirect()->route('solicitudes.ver', $solicitud->id)
                              ->with('error', 'Ya existe una solicitud aceptada para esta mascota.');
        }

        $mascota->estado_adopcion = 'adoptada';
        $mascota->save();

        SolicitudAdopcion::where('mascota_id', $mascota->ID_mascota_adop)
                          ->where('estado', 'pendiente')
                          ->where('id', '!=', $solicitud->id) 
                          ->update(['estado' => 'rechazada_automatica']);
    }

    $solicitud->estado = $estado;
    $solicitud->save();

    return redirect()->route('solicitudes.ver', $solicitud->id)
                     ->with('success', "La solicitud ha sido marcada como {$estado} con éxito. El estado de la mascota es ahora 'adoptada'.");
}
}
