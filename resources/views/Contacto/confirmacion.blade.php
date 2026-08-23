@extends('layouts.app')

@section('content')
    <div class="alert alert-success">
        <h4>¡Gracias, {{ $nombre }}!</h4>
        <p>Tu solicitud fue enviada correctamente. Pronto nos pondremos en contacto contigo.</p>
    </div>

    <a href="{{ route('lugares.index') }}" class="btn btn-primary">Volver al catálogo</a>
@endsection