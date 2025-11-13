@extends('layout')

@section('title', 'Crear Producto')

@section('content')
    <div class="container">
        <h1 class="mb-4">Crear nuevo producto</h1>
    </div>
    <form action="{{ route('productos.store') }}" method="POST" class="row g-3">
        @csrf
        @include('productos.form')
        <div>
            <button class="btn btn-success" >Guardar</button>
            <a href="{{ route('productos.index') }}" class="btn btn-danger">Cancelar</a>
        </div>
    </form>
@endsection