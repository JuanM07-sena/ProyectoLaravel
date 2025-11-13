@extends('layout')

@section('title', 'Lista de productos')
@section('nav-titulo', 'Página de Productos')
@section('content')
<button class="btn btn-success mb-3" onclick="location.href='{{ route('productos.create')}}'">Añadir producto</button>
    @if($productos->count())

        <div class="table-responsive">
            <table class="table table-striped align-middle">
        </div>
        <thead>
            <tr>
                <th>ID</th>
                <th>Categoria</th>
                <th>Nombre</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Descripción</th>
                 <th></th>
                    <th><th>
                
            </tr>
        </thead>
        <tbody>
            @foreach($productos as $prod)
                <tr>
                    <td>{{ $prod->id}}</td>
                    <td>{{ $prod->categoria->nombre}}</td>
                    <td>{{ $prod->nombre }}</td>
                    <td>{{ $prod->precio }}</td>
                    <td>{{ $prod->stock }}</td>
                    <td>{{ $prod->descripcion }}</td>
                    <td>
                        <a class="btn btn-success btn-sm" href="{{ route('productos.edit', $prod) }}">Editar</a>
                        <form action="{{ route('productos.destroy', $prod) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de eliminar {{$prod->nombre}}?')">Eliminar</button>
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