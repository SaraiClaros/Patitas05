@extends('layouts.navigation')

@section('title', 'Mis Mascotas')

@section('content')

<style>
body {
    font-family: Arial, sans-serif;
    background-color: #f3f3f3;
    margin: 0;
    padding: 20px;
}
h1{
    color: #e491a8;
}
h2{
    color: #FF8C69;
}

.titulo {
    text-align: center;
    margin-bottom: 30px;
    color: #333;
}

.contenedor-tarjetas {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
    gap: 20px;
    padding: 0 40px;
}

.tarjeta {
    background-color: white;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    padding: 20px;
    text-align: center;
}

.foto-mascota {
    width: 100%;
    height: 180px;
    object-fit: cover;
    border-radius: 8px;
    margin-bottom: 15px;
}

.btn-info {
    display: inline-block;
    margin-top: 10px;
    padding: 8px 12px;
    background-color: #e491a8;
    color: white;
    text-decoration: none;
    border-radius: 5px;
    font-weight: bold;
    transition: background-color 0.3s;
}

.btn-info:hover {
    background-color: #d37590;
}
</style>

<div class="container">
    <h1>Mis mascotas en adopción</h1>

    @if($mascotas->isEmpty())
        <p>No has subido mascotas aún.</p>
    @else

        <h2>Adopta con responsabilidad</h2>
       
        <div class="contenedor-tarjetas">
            @foreach ($mascotas as $mascota)
                <div class="tarjeta">
                    <img src="{{ asset('storage/' . $mascota->foto) }}" alt="Foto de {{ $mascota->nombre }}" class="foto-mascota">

                    <p><strong>ID:</strong> {{ $mascota->ID_mascota_adop }}</p>
                    <h2>{{ $mascota->nombre }}</h2>
                    <p><strong>Edad:</strong> {{ $mascota->edad }}</p>

                    <a href="{{ route('adopta.show', $mascota->ID_mascota_adop) }}" class="btn-info">
                        Más información
                    </a>
                </div>
            @endforeach
        </div>
    @endif

    <a href="{{ url()->previous() }}" class="btn btn-secondary">Regresar</a>
</div>

@endsection
