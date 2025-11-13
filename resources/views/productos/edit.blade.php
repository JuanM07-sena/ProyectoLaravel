@extends('layout')

@section('title', 'Editar productos')

@section('content')
    <div class="container">
        <h1 class="mb-4">Editar productos</h1>
        <form action="{{ route('productos.update', ['producto' => $producto]) }}" method="POST">
            @csrf
            @method('PUT')
            @include('productos.form', ['producto' => $producto])
            <button type="submit" class="btn btn-primary">Actualizar producto</button>
        </form>
    </div>
@endsection