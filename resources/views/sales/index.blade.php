@extends('layouts.master')

@section('content')
<div class="container py-4">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="text-danger fw-bold">
            <i class="fas fa-chair me-2"></i> Mesas y Cuentas
        </h3>
        <a href="{{ route('sales.create') }}" class="btn btn-danger">
            <i class="fas fa-plus"></i> Nueva Cuenta
        </a>
    </div>

    <div class="row g-4">
        @forelse($tables as $table)
            <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body text-center">
                        <h5 class="fw-bold text-danger mb-3">{{ $table->name }}</h5>

                        @if($table->sales->isEmpty())
                            <p class="text-muted">Sin cuenta activa</p>
                            <a href="{{ route('sales.create', ['table_id' => $table->id]) }}" 
                               class="btn btn-outline-danger btn-sm">Abrir cuenta</a>
                        @else
                            @php $sale = $table->sales->first(); @endphp
                            <p class="text-muted">Cuenta #{{ $sale->id }}</p>
                            <p><strong>Total:</strong> ${{ number_format($sale->total, 2) }}</p>
                            <p><span class="badge bg-warning text-dark">{{ ucfirst($sale->status) }}</span></p>
                            <div class="d-flex justify-content-center gap-2">
                                <a href="{{ route('sales.show', $sale) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <form action="{{ route('sales.destroy', $sale) }}" method="POST" onsubmit="return confirm('¿Eliminar cuenta?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <p class="text-center text-muted">No hay mesas registradas.</p>
        @endforelse
    </div>
</div>
@stop
