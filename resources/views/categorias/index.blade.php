@extends('layout')

@section('title', 'Lista de categorias')
@section('nav-titulo', 'Página de Categorias')
@section('content')
<button class="btn btn-success mb-3" onclick="location.href='{{ route('categorias.create') }}'">Añadir categoria</button>
    @if($categorias->count())

        <div class="table-responsive">
            <table class="table table-striped align-middle">
        </div>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Descripción</th>
                 <th></th>
                    <th><th>
                
            </tr>
        </thead>
        <tbody>
            @foreach($categorias as $categ)
                <tr>
                    <td>{{$categ->id}}</td>
                    <td>{{ $categ->nombre }}</td>
                    <td>{{ $categ->descripcion }}</td>
                    <td>
                        <a class="btn btn-success btn-sm" href="{{ route('categorias.edit', $categ) }}">Editar</a>
                        <form action="{{ route('categorias.destroy', $categ) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de eliminar {{$categ->nombre}}?')">Eliminar</button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    </div>
@else
    <p class="text-muted">No hay productos aún.</p>
@endif

@endsection