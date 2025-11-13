@extends('layout')

@section('title' , 'Crear Vendedor')

@section('content')

<div class="container">
    <h1>Crear nuevo vendedor</h1>
    <form action="{{ route('vendedores.store') }}" method="POST">
        @csrf
    <div class="mb-3">
        <label for="nombre" class="form-label">Nombre</label>
        <input type="text" class="form-control" id="nombre" name="nombre" required>
    </div>
    <div class="mb-3">
        <label for="cargo" class="form-label">Cargo</label>
        <input type="text" class="form-control" id="cargo" name="cargo" required>
    </div>
    <div class="mb-3">
        <label for="telefono" class="form-label">Teléfono</label>
        <input type="number" class="form-control" id="telefono" name="telefono" required>
    </div>
    <button type="submit" class="btn btn-primary">Guardar</button>
    </form>
</div>

@endsection