@extends('layouts.master')

@section('content')
    <div class="container py-4">

        <h3 class="text-danger fw-bold mb-3">
            <i class="fas fa-receipt me-2"></i> Cuenta #{{ $sale->id }} ({{ $sale->table->name }})
        </h3>

        {{-- Mensajes --}}
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        {{-- Agregar producto --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <form action="{{ route('sales.addProduct', $sale) }}" method="POST" class="row g-3 align-items-end">
                    @csrf
                    <div class="col-md-6">
                        <label class="form-label">Producto *</label>
                        <select name="product_id" id="productSelect" class="form-select" required>
                            <option value="">Seleccione un producto</option>
                            @foreach ($products as $product)
                                <option value="{{ $product->id }}" data-stock="{{ $product->stock }}">
                                    {{ $product->name }} — ${{ number_format($product->price, 2) }} (Stock:
                                    {{ $product->stock }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Cantidad *</label>
                        <input type="number" name="quantity" id="quantityInput" class="form-control" min="1"
                            value="1" required>
                    </div>
                    <div class="col-md-3">
                        <button class="btn btn-danger w-100">
                            <i class="fas fa-plus"></i> Agregar
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Lista de productos --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <table class="table table-hover text-center align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Producto</th>
                            <th>Cantidad</th>
                            <th>Precio</th>
                            <th>Subtotal</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($sale->details as $detail)
                            <tr class="{{ $detail->commanded ? 'table-success' : '' }}">
                                <td>{{ $detail->product->name }}</td>
                                <td>{{ $detail->quantity }}</td>
                                <td>${{ number_format($detail->price, 2) }}</td>
                                <td>${{ number_format($detail->subtotal, 2) }}</td>
                                <td>
                                    @if ($detail->commanded)
                                        <span class="badge bg-success">Comandado</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Pendiente</span>
                                    @endif
                                </td>
                                <td>
                                    <form action="{{ route('sales.deleteDetail', $detail) }}" method="POST"
                                        onsubmit="return confirm('¿Eliminar este producto?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                {{-- ✅ Botón Comandar --}}
                @php
                    $noComandados = $sale->details->where('commanded', false)->count();
                @endphp

                @if ($noComandados > 0)
                    <form action="{{ route('sales.command', $sale) }}" method="POST" class="text-end mt-3">
                        @csrf
                        <button class="btn btn-primary">
                            <i class="fas fa-concierge-bell"></i> Comandar ({{ $noComandados }})
                        </button>
                    </form>
                @endif

                <div class="text-end mt-3">
                    <h5 class="fw-bold text-danger">Total: ${{ number_format($sale->total, 2) }}</h5>
                </div>
            </div>
        </div>


        {{-- Pago --}}
        @role('Admin')
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <form action="{{ route('sales.pay', $sale) }}" method="POST" class="row g-3 align-items-end">
                        @csrf
                        <div class="col-md-6">
                            <label class="form-label">Método de pago *</label>
                            <select name="payment_method_id" class="form-select" required>
                                <option value="">Seleccione una opción</option>
                                @foreach ($methods as $method)
                                    <option value="{{ $method->id }}">{{ $method->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 text-end">
                            <button class="btn btn-success">
                                <i class="fas fa-check"></i> Marcar como Pagada
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endrole


    </div>

    {{-- Script para validar stock --}}
    <script>
        document.getElementById('productSelect').addEventListener('change', function() {
            const selected = this.options[this.selectedIndex];
            const stock = selected.getAttribute('data-stock');
            const input = document.getElementById('quantityInput');
            input.max = stock;
        });
    </script>
@stop
