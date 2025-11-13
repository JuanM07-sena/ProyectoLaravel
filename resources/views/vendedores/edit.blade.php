@extends('layout')

@section('title','Editar Vendedor')

@section('content')
<div class="container">
    <h1>Editar Vendedor</h1>
    <form action="{{route('vendedores.update', ['vendedore' => $vendedor])}}" method="POST">
    @csrf
    @method('PUT')
    @include('vendedores.form', ['vendedor' => $vendedor])
    <button type="submit" class="btn btn-primary">Guardar</button>

    </form>
</div>
@endsection