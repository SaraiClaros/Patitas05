@extends('layouts.navigation')

@section('title', 'Detalle de Solicitud')


<style>
body {
    background: #f5f5f5; 
}

.detalle-card {
    max-width: 700px;
    margin: 30px auto;
    padding: 30px 40px;
    border-radius: 12px;
    background: #fff;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.detalle-card h2 {
    text-align: center;
    margin-bottom: 30px;
    padding-bottom: 10px;
    color: #2c59a2;
    border-bottom: 3px solid #FF8C69; 
}

.detalle-item {
    display: flex;
    justify-content: space-between;
    padding: 10px 0;
    margin-bottom: 5px;
    border-bottom: 1px dashed #e0e0e0; 
}

.detalle-item:last-child {
    border-bottom: none;
}

.detalle-item span:first-child {
    font-weight: 600;
    color: #555; 

.detalle-item .valor {
    font-weight: 500;
    color: #333;
    text-align: right;
}

.estado-actual {
    font-weight: bold;
    color: #2c59a2;
}


.acciones-container {
    display: flex;
    justify-content: center;
    gap: 20px;
    margin-top: 30px;
}

.action-btn, .volver-btn {
    padding: 10px 20px;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    text-align: center;
    transition: background 0.2s, transform 0.2s;
    text-decoration: none;
    flex-grow: 1;
    max-width: 150px;
}

/* Botón Aceptar */
.btn-aceptar {
    background-color: #28a745;
    color: white;
}
.btn-aceptar:hover {
    background-color: #218838;
    transform: scale(1.05);
}

/* Botón Rechazar */
.btn-rechazar {
    background-color: #dc3545; 
    color: white;
}
.btn-rechazar:hover {
    background-color: #c82333;
    transform: scale(1.05);
}


.volver-btn {
    background-color: #e491a8; 
    color: #fff;
    margin-top: 20px;
    margin-bottom: 0;
    max-width: 200px; 
}
.volver-btn:hover {
    background-color: #FF8C69; 
</style>


@section('content')
<div class="detalle-card">
    <h2>Detalle de la Solicitud</h2>

    <div class="detalle-item">
        <span>Motivo:</span>
        <span class="valor">{{ $solicitud->motivo }}</span>
    </div>
    <div class="detalle-item">
        <span>Nombre:</span>
        <span class="valor">{{ $solicitud->Nombre }}</span>
    </div>
    <div class="detalle-item">
        <span>DUI:</span>
        <span class="valor">{{ $solicitud->DUI }}</span>
    </div>
    <div class="detalle-item">
        <span>Edad:</span>
        <span class="valor">{{ $solicitud->edad }}</span>
    </div>
    <div class="detalle-item">
        <span>Teléfono:</span>
        <span class="valor">{{ $solicitud->telefono }}</span>
    </div>
    <div class="detalle-item">
        <span>Dirección:</span>
        <span class="valor">{{ $solicitud->direccion }}</span>
    </div>
    <div class="detalle-item">
        <span>Tipo de Casa:</span>
        <span class="valor">{{ $solicitud->tipo_casa }}</span>
    </div>
    <div class="detalle-item">
        <span>Personas en Casa:</span>
        <span class="valor">{{ $solicitud->personas_casa }}</span>
    </div>
    <div class="detalle-item">
        <span>Personas Enteradas:</span>
        <span class="valor">{{ $solicitud->personas_enteradas }}</span>
    </div>
    <div class="detalle-item">
        <span>Mascotas en Casa:</span>
        <span class="valor">{{ $solicitud->mascotas_casa }}</span>
    </div>
    <div class="detalle-item">
        <span>Visitas:</span>
        <span class="valor">{{ $solicitud->visitas }}</span>
    </div>
    <div class="detalle-item">
        <span>Estado:</span>
        <span class="valor">{{ $solicitud->estado }}</span>
    </div>

    @if ($solicitud->estado === 'pendiente')
    <div class="acciones-container">
        
        
        <form method="POST" action="{{ route('solicitudes.actualizar', ['id' => $solicitud->id, 'estado' => 'aceptada']) }}">
            @csrf
            @method('PUT')
            <button type="submit" class="action-btn btn-aceptar">Aceptar</button>
        </form>

        
        <form method="POST" action="{{ route('solicitudes.actualizar', ['id' => $solicitud->id, 'estado' => 'rechazada']) }}">
            @csrf
            @method('PUT')
            <button type="submit" class="action-btn btn-rechazar">Rechazar</button>
        </form>

    </div>
    @endif

    
</div>
@endsection