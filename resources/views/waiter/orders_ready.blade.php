@extends('layouts.master')

@section('content')
<div class="container py-4">
    <h3 class="text-danger fw-bold mb-4">
        <i class="fas fa-bell me-2"></i> Pedidos Listos para Entregar
    </h3>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            @if($sales->isEmpty())
                <p class="text-center text-muted py-4">No hay pedidos listos aún.</p>
            @else
                <div class="list-group">
                    @foreach($sales as $sale)
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="fw-bold text-danger mb-1">
                                        <i class="fas fa-chair me-2"></i> Mesa {{ $sale->table->name }}
                                    </h6>
                                    <small class="text-muted">
                                        <i class="fas fa-user me-1"></i> Mesero: {{ $sale->mesero->name ?? 'Sin asignar' }} <br>
                                        <i class="far fa-clock me-1"></i> {{ \Carbon\Carbon::parse($sale->sale_date)->format('d/m/Y H:i') }}
                                    </small>
                                </div>

                                {{-- ✅ Contador total de unidades preparadas --}}
                                @php
                                    $totalPreparados = $sale->details->where('status', 'preparado')->sum('quantity');
                                @endphp
                                <span class="badge bg-info text-dark">{{ $totalPreparados }} productos</span>
                            </div>

                            {{-- ✅ Lista de productos listos con cantidad --}}
                            <ul class="list-group list-group-flush mt-2">
                                @foreach($sale->details->where('status', 'preparado') as $detail)
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <div>
                                            <strong>{{ $detail->product->name }}</strong>
                                            <span class="badge bg-secondary ms-2">{{ $detail->quantity }}</span>
                                        </div>

                                        <form action="{{ route('waiter.markDelivered', $detail) }}" method="POST" onsubmit="return confirm('¿Marcar este producto como entregado?')">
                                            @csrf
                                            <button class="btn btn-success btn-sm">
                                                <i class="fas fa-check"></i> Entregado
                                            </button>
                                        </form>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@stop
