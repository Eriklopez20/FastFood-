@extends('layouts.master')

@section('content')
<div class="container py-4">

    {{-- Mensaje de éxito --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Título y botón --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="text-danger fw-bold mb-0">
            <i class="fas fa-warehouse me-2"></i> Inventario
        </h3>
        <a href="{{ route('inventory.manage') }}" class="btn btn-danger">
            <i class="fas fa-cogs"></i> Gestionar Inventario
        </a>
    </div>

    {{-- Tabla de productos --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle text-center">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Producto</th>
                            <th>Categoría</th>
                            <th>Precio Unitario</th>
                            <th>Cantidad en Stock</th>
                            <th>Valor Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($products as $product)
                            <tr>
                                <td>{{ $product->id }}</td>
                                <td class="fw-semibold">{{ $product->name }}</td>
                                <td>{{ $product->category->name ?? '—' }}</td>
                                <td>${{ number_format($product->price, 2) }}</td>
                                <td>
                                    <span class="badge bg-{{ $product->stock > 10 ? 'success' : ($product->stock > 0 ? 'warning' : 'danger') }}">
                                        {{ $product->stock }}
                                    </span>
                                </td>
                                <td>${{ number_format($product->price * $product->stock, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-muted py-4">No hay productos en el inventario.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Totales --}}
            <div class="mt-4">
                <p class="fw-bold">Total de productos: {{ $totalProducts }}</p>
                <p class="fw-bold text-danger">Valor total del inventario: ${{ number_format($totalValue, 2) }}</p>
            </div>
        </div>
    </div>
</div>
@stop
