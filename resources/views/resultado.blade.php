@extends('layouts.app')

@section('contenido')
<div class="card">
    <h2>Resultado</h2>
    
    <div class="info-group">
        <p><strong>Nombre:</strong> {{ $nombre }}</p>
        <p><strong>Edad:</strong> {{ $edad }}</p>
        <p><strong>Ocupación:</strong> {{ $ocupacion }}</p>
    </div>

    <div class="message-box">
        <h3>{{ $mensaje }}</h3>
    </div>

    <a href="/" class="btn-volver">Volver</a>
</div>
@endsection