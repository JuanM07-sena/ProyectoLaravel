@extends('layout')

@section('title', 'Editar categorias')

@section('content')
    <div class="container">
        <h1 class="mb-4">Editar categorias</h1>
        <form action="{{ route('categorias.update', ['categoria' => $categoria]) }}" method="POST">
            @csrf
            @method('PUT')
            @include('categorias.form', ['categoria' => $categoria])
            <br>
            <button type="submit" class="btn btn-primary">Actualizar categoria</button>
        </form>
    </div>
@endsection