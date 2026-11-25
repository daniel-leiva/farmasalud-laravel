@extends('layouts.app')
@section('content')
<div class="container">
    <h1 class="text-center">Bitacora de Productos Modificados</h1>
    <div class="row">
        @foreach($productos as $producto)
        <div class="col-sm-6">
            <div class="card">
                <img src="{{ $producto['imagen'] }}" class="card-img-top" alt="..." height="400">
                <div class="card-body">
                <h5 class="card-title">{{ $producto['marca'] }}</h5>
                <p class="card-text">{{ 'Descripcion: '.$producto['descripcion'].', Marca: '.$producto['marca'].
                ', Precio: '.$producto['precio'].', Id Presentación: '.$producto['presentacion_id']}}</p>

                <form action="{{ route('bitacora_modificados.destroy',$producto['id']) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm"><i class="fa fa-fw fa-trash"></i>Eliminar</button>
                </form>
                </div>
            </div>
        </div>
    @endforeach
    </div>
</div>
@endsection