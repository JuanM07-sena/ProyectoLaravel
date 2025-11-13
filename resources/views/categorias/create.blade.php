@extends('layout')

@section('title', 'Crear Categoria')

@section('content')
    <div class="container">
        <h1 class="mb-4">Crear nueva categoria</h1>
    </div>
    <form action="{{ route('categorias.store') }}" method="POST" class="row g-3">
        @csrf
        {{-- Enviamos $categorias al partial --}}
        @include('categorias.form', [
            'categoria' => new \App\Models\Categoria()
        ])
        <div>
            <button class="btn btn-success" >Guardar</button>
            <a href="{{ route('categorias.index') }}" class="btn btn-danger">Cancelar</a>
        </div>
    </form>
@endsection