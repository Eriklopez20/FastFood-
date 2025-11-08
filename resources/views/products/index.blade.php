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

    {{-- Encabezado --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="mb-0 text-danger fw-bold">
            <i class="fas fa-boxes me-2"></i> Productos
        </h3>
        <a href="{{ route('products.create') }}" class="btn btn-danger">
            <i class="fas fa-plus"></i> Nuevo Producto
        </a>
    </div>

    {{-- Contenedor de tarjetas --}}
    <div class="row g-4">
        @forelse ($products as $product)
            <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                <div class="card h-100 border-0 shadow-sm">
                    @if(isset($product->image))
                        <img src="{{ asset('storage/' . $product->image) }}" 
                             class="card-img-top" alt="{{ $product->name }}" style="height: 160px; object-fit: cover;">
                    @else
                        <div class="bg-light d-flex align-items-center justify-content-center" 
                             style="height: 160px;">
                            <i class="fas fa-utensils fa-3x text-muted"></i>
                        </div>
                    @endif

                    <div class="card-body">
                        <h5 class="card-title fw-bold">{{ $product->name }}</h5>
                        <p class="card-text text-muted small mb-1">{{ $product->description ?? 'Sin descripción' }}</p>
                        <p class="mb-1"><strong>Precio:</strong> ${{ number_format($product->price, 2) }}</p>
                        <p class="mb-2">
                            <strong>Stock:</strong> 
                            <span class="badge bg-{{ $product->stock > 10 ? 'success' : 'warning' }}">
                                {{ $product->stock }}
                            </span>
                        </p>
                        <span class="badge bg-secondary">{{ $product->category->name ?? 'Sin categoría' }}</span>
                    </div>

                    <div class="card-footer bg-white border-top-0 d-flex justify-content-between">
                        <a href="{{ route('products.edit', $product) }}" class="btn btn-outline-warning btn-sm">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('products.destroy', $product) }}" method="POST" 
                              onsubmit="return confirm('¿Eliminar este producto?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                <p class="text-muted mb-0">No hay productos registrados.</p>
            </div>
        @endforelse
    </div>

    {{-- Paginación --}}
    <div class="d-flex justify-content-center mt-4">
        {{ $products->links() }}
    </div>
</div>
@stop
