@extends('layouts.master')

@section('content')
    <div class="container py-4">
        <h3 class="text-danger fw-bold mb-4">
            <i class="fas fa-concierge-bell me-2"></i> Órdenes en Cocina
        </h3>

        <div class="card shadow-sm border-0">
            <div class="card-body">
                @if ($sales->isEmpty())
                    <p class="text-center text-muted py-4">No hay comandas pendientes.</p>
                @else
                    <div class="list-group">
                        @foreach ($sales as $sale)
                            <button type="button"
                                class="list-group-item list-group-item-action d-flex justify-content-between align-items-center"
                                data-bs-toggle="modal" data-bs-target="#modalSale{{ $sale->id }}">
                                <div>
                                    <h6 class="mb-1 fw-bold text-danger">
                                        <i class="fas fa-utensils me-2"></i> Mesa {{ $sale->table->name }}
                                    </h6>
                                    <small class="text-muted">
                                        <i class="fas fa-user me-1"></i> Mesero: {{ $sale->mesero->name ?? '—' }} |
                                        <i class="far fa-clock me-1"></i>
                                        {{ \Carbon\Carbon::parse($sale->sale_date)->format('d/m/Y H:i') }}
                                    </small>
                                </div>
                                <span class="badge bg-danger rounded-pill">{{ $sale->details->count() }} items</span>
                            </button>

                            <!-- Modal de detalles de la comanda -->
                            <div class="modal fade" id="modalSale{{ $sale->id }}" tabindex="-1"
                                aria-labelledby="modalSaleLabel{{ $sale->id }}" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content border-0 shadow-sm">
                                        <div class="modal-header bg-danger text-white">
                                            <h5 class="modal-title" id="modalSaleLabel{{ $sale->id }}">
                                                <i class="fas fa-receipt me-2"></i> Comanda - Mesa {{ $sale->table->name }}
                                            </h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <ul class="list-group">
                                                <ul class="list-group">
                                                    @foreach ($sale->details as $detail)
                                                        <li
                                                            class="list-group-item d-flex justify-content-between align-items-center">
                                                            <div>
                                                                <strong>{{ $detail->product->name }}</strong>
                                                                <br>
                                                                <small class="text-muted">Cantidad:
                                                                    {{ $detail->quantity }}</small>
                                                            </div>

                                                            <form action="{{ route('kitchen.updateStatus', $detail) }}"
                                                                method="POST" class="d-flex align-items-center">
                                                                @csrf
                                                                <select name="status"
                                                                    class="form-select form-select-sm me-2"
                                                                    onchange="this.form.submit()" style="width: 130px;">
                                                                    <option value="pendiente"
                                                                        {{ $detail->status == 'pendiente' ? 'selected' : '' }}>
                                                                        Pendiente</option>
                                                                    <option value="preparado"
                                                                        {{ $detail->status == 'preparado' ? 'selected' : '' }}>
                                                                        Preparado</option>
                                                                    <option value="entregado"
                                                                        {{ $detail->status == 'entregado' ? 'selected' : '' }}>
                                                                        Entregado</option>
                                                                </select>

                                                                @if ($detail->status == 'pendiente')
                                                                    <span
                                                                        class="badge bg-warning text-dark">Pendiente</span>
                                                                @elseif($detail->status == 'preparado')
                                                                    <span class="badge bg-info text-dark">Preparado</span>
                                                                @else
                                                                    <span class="badge bg-success">Entregado</span>
                                                                @endif
                                                            </form>
                                                        </li>
                                                    @endforeach
                                                </ul>

                                            </ul>
                                            <div class="mt-3 text-end">
                                                <small class="text-muted">
                                                    <i class="far fa-clock me-1"></i> Abierta:
                                                    {{ \Carbon\Carbon::parse($sale->sale_date)->format('d/m/Y H:i') }}
                                                </small>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button class="btn btn-secondary btn-sm" data-bs-dismiss="modal">
                                                <i class="fas fa-times"></i> Cerrar
                                            </button>
                                            {{-- Aquí podrías agregar botón para marcar como "Preparada" --}}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
@stop
