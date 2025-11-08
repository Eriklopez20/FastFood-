@extends('layouts.master')

@push('head')
@endpush


@section('content')
<div class="container-fluid py-3">
    <div class="row mb-4">
        <div class="col-12 text-center">
            <h1 class="fw-bold text-danger">
    <i class="fas fa-utensils me-2"></i>Bienvenido a Fast Food
</h1>
<p class="text-muted">
    Sistema web integral para la gestión de inventario, ventas y control de productos en negocios de comida rápida.
</p>

        </div>
    </div>

    {{-- Estadísticas principales --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3 col-6">
            <div class="small-box bg-danger shadow">
                <div class="inner">
                    <h3>120</h3>
                    <p>Productos en Inventario</p>
                </div>
                <div class="icon">
                    <i class="fas fa-boxes"></i>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-6">
            <div class="small-box bg-success shadow">
                <div class="inner">
                    <h3>45</h3>
                    <p>Ventas del Día</p>
                </div>
                <div class="icon">
                    <i class="fas fa-cash-register"></i>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-6">
            <div class="small-box bg-warning shadow">
                <div class="inner">
                    <h3>$1.250.000</h3>
                    <p>Total en Ventas</p>
                </div>
                <div class="icon">
                    <i class="fas fa-dollar-sign"></i>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-6">
            <div class="small-box bg-info shadow">
                <div class="inner">
                    <h3>5</h3>
                    <p>Alertas de Stock Bajo</p>
                </div>
                <div class="icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
            </div>
        </div>
    </div>

    @role('Admin')

        {{-- Sección de módulos principales --}}
        <div class="row g-4">
            <div class="col-md-4 col-12">
                <div class="card shadow-lg border-0 h-100" data-aos="fade-up">
                    <div class="card-body text-center">
                        <img src="{{ asset('fastfood/images/icon/hamburguesa.png') }}" class="custom-img mb-3" alt="">
                        <h5 class="fw-bold">Gestión de Productos</h5>
                        <p class="text-muted small">Agrega, edita o elimina productos del inventario fácilmente.</p>
                        <a href="{{ route('products.index') }}" class="btn btn-outline-danger btn-sm mt-2">
                            <i class="fas fa-box-open me-1"></i> Ir al módulo
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-4 col-12">
                <div class="card shadow-lg border-0 h-100" data-aos="fade-up" data-aos-delay="200">
                    <div class="card-body text-center">
                        <img src="{{ asset('fastfood/images/icon/taco.png') }}" class="custom-img mb-3" alt="">
                        <h5 class="fw-bold">Gestión de Ventas</h5>
                        <p class="text-muted small">Registra ventas, selecciona métodos de pago y genera reportes rápidos.</p>
                        <a href="{{ route('sales.index') }}" class="btn btn-outline-success btn-sm mt-2">
                            <i class="fas fa-receipt me-1"></i> Ir al módulo
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-4 col-12">
                <div class="card shadow-lg border-0 h-100" data-aos="fade-up" data-aos-delay="400">
                    <div class="card-body text-center">
                        <img src="{{ asset('fastfood/images/icon/tiempo.png') }}" class="custom-img mb-3" alt="">
                        <h5 class="fw-bold">Reportes</h5>
                        <p class="text-muted small">Consulta el valor total del inventario y las ventas por períodos.</p>
                        <a href="{{ route('reports.sales') }}" class="btn btn-outline-info btn-sm mt-2">
                            <i class="fas fa-chart-line me-1"></i> Ver reportes
                        </a>
                    </div>
                </div>
            </div>
        @endrole
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        AOS.init();
    });
</script>
@endpush
