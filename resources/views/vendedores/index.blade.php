@extends('layout')

@section('title', 'Lista de vendedores')

@section('content')
<button class="btn btn-success mb-3" onclick="location.href='{{ route('vendedores.create') }}'">Añadir vendedor</button>
    @if($vendedores->count())



    <div class="table-responsive">
        <table class="table table-striped align-middle">
         
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Cargo</th>
                    <th>Telefono</th>
                    <th></th>
                    <th><th>
            </thead>
                </tr>
            <tbody>
                @foreach($vendedores as $vend)
                <tr>
                    <td>{{$vend->id}}</td>
                    <td>{{$vend->nombre}}</a></td>
                    <td>{{$vend->cargo}}</td>
                    <td>{{$vend->telefono}}</td>
                    <td>
                        <a class="btn btn-success" href="{{route('vendedores.edit', $vend)}}">Editar</a>
</td>
<td>
                        <form action=" {{route('vendedores.destroy', $vend)}}" method="Post" onsubmit="return confirm('¿Desea eliminar a {{$vend->nombre}}?')">
                            @csrf @method('DELETE')
                        <button class="btn btn-danger">Eliminar</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <p class="text-muted">No hay Vendedores aún.</p>
    @endif
    @endsection
    