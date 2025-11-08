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
        <h3 class="mb-0 text-danger fw-bold">
            <i class="fas fa-credit-card me-2"></i> Métodos de Pago
        </h3>
        <a href="{{ route('payment_methods.create') }}" class="btn btn-danger">
            <i class="fas fa-plus"></i> Nuevo
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <table class="table table-hover align-middle text-center">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($methods as $method)
                        <tr>
                            <td>{{ $method->id }}</td>
                            <td class="fw-semibold">{{ $method->name }}</td>
                            <td class="text-muted">{{ $method->description ?? '—' }}</td>
                            <td>
                                <div class="btn-group">
                                    <a href="{{ route('payment_methods.edit', $method) }}" class="btn btn-sm btn-outline-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('payment_methods.destroy', $method) }}" method="POST" onsubmit="return confirm('¿Eliminar este método?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-muted py-4">No hay métodos registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="d-flex justify-content-center mt-3">
                {{ $methods->links() }}
            </div>
        </div>
    </div>
</div>
@stop
