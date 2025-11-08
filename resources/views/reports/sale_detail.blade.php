@extends('layouts.master')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="text-danger fw-bold">
            <i class="fas fa-file-invoice-dollar me-2"></i> Detalle de Venta #{{ $sale->id }}
        </h3>
        <a href="{{ route('reports.sales') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Volver al reporte
        </a>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6">
                    <p><strong>Mesa:</strong> {{ $sale->table->name ?? '—' }}</p>
                    <p><strong>Fecha:</strong> {{ \Carbon\Carbon::parse($sale->sale_date)->format('d/m/Y H:i') }}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Método de pago:</strong> {{ $sale->paymentMethod->name ?? '—' }}</p>
                    <p><strong>Estado:</strong> 
                        <span class="badge bg-{{ $sale->status == 'pagada' ? 'success' : 'warning' }}">
                            {{ ucfirst($sale->status) }}
                        </span>
                    </p>
                </div>
            </div>

            <hr>

            <h5 class="fw-bold mb-3">Productos Vendidos</h5>
            <div class="table-responsive">
                <table class="table table-bordered text-center align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Producto</th>
                            <th>Cantidad</th>
                            <th>Precio</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sale->details as $detail)
                            <tr>
                                <td>{{ $detail->product->name }}</td>
                                <td>{{ $detail->quantity }}</td>
                                <td>${{ number_format($detail->price, 2) }}</td>
                                <td>${{ number_format($detail->subtotal, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="text-end mt-3">
                <h5 class="fw-bold text-danger">Total de la venta: ${{ number_format($sale->total, 2) }}</h5>
            </div>
        </div>
    </div>

</div>
@stop
