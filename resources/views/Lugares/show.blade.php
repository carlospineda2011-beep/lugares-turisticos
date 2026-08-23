@extends('layouts.app')

@section('content')
    <a href="{{ route('lugares.index') }}" class="btn btn-secondary mb-3">← Volver</a>

    <div class="card">
        <div class="card-body">
            <h1 class="card-title">{{ $lugar['titulo'] }}</h1>
            <p><strong>Departamento:</strong> {{ $lugar['departamento'] }}</p>
            <p><strong>Categoría:</strong> {{ $lugar['categoria'] }}</p>
            <p><strong>Precio:</strong> ${{ $lugar['precio'] }}</p>
            <p><strong>Descripción:</strong> {{ $lugar['descripcion'] }}</p>

            <a href="{{ route('contacto.create', $lugar['id']) }}" class="btn btn-primary">
                Solicitar más información
            </a>
        </div>
    </div>
@endsection