@extends('layouts.app')

@section('content')
    <h1 class="mb-4">Destinos Turísticos</h1>
    <div class="row">
        @foreach ($lugares as $lugar)
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">{{ $lugar['titulo'] }}</h5>
                        <p class="card-text">
                            <strong>Departamento:</strong> {{ $lugar['departamento'] }}<br>
                            <strong>Categoría:</strong> {{ $lugar['categoria'] }}<br>
                            <strong>Precio:</strong> ${{ $lugar['precio'] }}
                        </p>
                        <a href="{{ route('lugares.show', $lugar['id']) }}" class="btn btn-primary">Ver más</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection