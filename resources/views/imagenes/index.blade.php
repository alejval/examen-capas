@extends('layout')

@section('content')
<h3 class="mb-3">Imágenes</h3>

@if($imagenes->count() == 0)
    <div class="alert alert-info">
        No hay imágenes todavía. <a href="{{ route('imagenes.create') }}">Sube la primera</a>.
    </div>
@else
    <div id="carouselExample" class="carousel slide shadow-sm" data-bs-ride="carousel">
        <div class="carousel-inner">

            @foreach($imagenes as $img)
                <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                    <img src="{{ asset('storage/'.$img->imagen) }}" class="d-block w-100" style="max-height: 450px; object-fit: cover;">

                    <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded p-2">
                        <h5 class="mb-1">{{ $img->titulo }}</h5>
                        <p class="mb-1">{{ $img->descripcion }}</p>
                        <small>Categoría: {{ $img->categoria?->nombre }}</small>
                    </div>
                </div>
            @endforeach

        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
            <span class="visually-hidden">Anterior</span>
        </button>

        <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
            <span class="visually-hidden">Siguiente</span>
        </button>
    </div>
@endif
@endsection
