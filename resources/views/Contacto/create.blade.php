@extends('layouts.app')

@section('content')
    <h1 class="mb-4">Solicitar información: {{ $lugar['titulo'] }}</h1>

    <form action="{{ route('contacto.store') }}" method="POST">
        @csrf
        <input type="hidden" name="lugar_id" value="{{ $lugar['id'] }}">

        <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input type="text" name="nombre" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Correo</label>
            <input type="email" name="correo" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Teléfono</label>
            <input type="text" name="telefono" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Mensaje</label>
            <textarea name="mensaje" class="form-control" rows="4" required></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Enviar</button>
    </form>
@endsection