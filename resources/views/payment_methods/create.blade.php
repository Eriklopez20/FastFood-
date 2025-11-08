@extends('layouts.master')

@section('content')
<div class="container py-4">
    <h3 class="text-danger fw-bold mb-3">
        <i class="fas fa-plus-circle me-2"></i> Nuevo Método de Pago
    </h3>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <form action="{{ route('payment_methods.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Nombre *</label>
                    <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
                    @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Descripción</label>
                    <textarea name="description" rows="3" class="form-control">{{ old('description') }}</textarea>
                    @error('description') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('payment_methods.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Volver
                    </a>
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-save"></i> Guardar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@stop
