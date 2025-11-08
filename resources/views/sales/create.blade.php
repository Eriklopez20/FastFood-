@extends('layouts.master')

@section('content')
    <div class="container py-4">
        <h3 class="text-danger fw-bold mb-3">
            <i class="fas fa-plus-circle me-2"></i> Abrir Nueva Cuenta
        </h3>

        <div class="card shadow-sm border-0">
            <div class="card-body">
                <form action="{{ route('sales.store') }}" method="POST">
                    @csrf

                    {{-- Mesa --}}
                    <div class="mb-3">
                        <label class="form-label">Mesa *</label>
                        <select name="table_id" class="form-select" required>
                            <option value="">Seleccione una mesa</option>
                            @foreach ($tables as $table)
                                <option value="{{ $table->id }}"
                                    {{ isset($selectedTable) && $selectedTable == $table->id ? 'selected' : '' }}>
                                    {{ $table->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>


                    {{-- Solo Admin puede elegir mesero --}}
                    @role('Admin')
                        <div class="mb-3">
                            <label class="form-label">Mesero Encargado *</label>
                            <select name="mesero_id" class="form-select" required>
                                <option value="">Seleccione un mesero</option>
                                @foreach ($meseros as $mesero)
                                    <option value="{{ $mesero->id }}">{{ $mesero->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endrole

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('sales.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Volver
                        </a>
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-save"></i> Abrir Cuenta
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@stop
