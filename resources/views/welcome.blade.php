@extends('layouts.template')

@section('content')
@foreach ($productos as $producto)
<div class="row rounded bg-warning text-dark justify-content-center">
<div class="col-lg-4 fs-5 mb-5 mt-5">
    <tr>
        <td><b>{{ $producto->nombre }}: </b></td>
        <br>
        <td>{{ $producto->descripcion }}</td>
        <br>
        <td>Marca: {{ $producto->marca }}</td>
        <br>
        <td>Precio: {{ $producto->precio }}</td>
    </tr>
</div>

    <div class="col-md-6 col-lg-3 mb-5 mt-5">
        <!-- Portfolio item 1-->
        <div class="portfolio-item mx-auto">
            <a class="portfolio-link" data-bs-toggle="modal" href="#portfolioModal1">
                <div class="portfolio-hover">
                    <div class="portfolio-hover-content"><i class="fas fa-plus fa-3x"></i></div>
                </div>
                <img class="img-fluid border border-dark rounded mx-auto d-block" style="width: 400px; height: 250px;" src=" {{ $producto->imagen }} " alt="Producto" />
            </a>
            <div class="portfolio-caption border border-dark rounded">
                <div class="portfolio-caption-heading"> {{ $producto->nombre }} </div>
                <div class="portfolio-caption-subheading text-muted"> {{ $producto->presentacione->nombre }} </div>
            </div>
        </div>
    </div>
<div>

    <!-- Portfolio item 1 modal popup-->
    <div class="portfolio-modal modal fade" id="portfolioModal1" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="close-modal" data-bs-dismiss="modal"><img src="assets/img/close-icon.svg" alt="Close modal" /></div>
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-8">
                            <div class="modal-body">
                                <!-- Project details-->
                                <h2 class="text-uppercase">  {{ $producto->nombre }} </h2>
                                <img class="img-fluid d-block mx-auto" style="width: 300px; height: 300px;" src=" {{ $producto->imagen }} " alt="..." />
                                <p class="fs-4"> {{ $producto->descripcion }} </p>
                                <ul class="list-inline fs-4">
                                    <li>
                                        <strong>Precio: </strong>
                                        {{ $producto->precio }}
                                    </li>
                                    <li>
                                        <strong>Presentación: </strong>
                                        {{ $producto->presentacione->nombre }}
                                    </li>
                                    <li>
                                        <strong>Marca: </strong>
                                        {{ $producto->marca }}
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endforeach

@endsection