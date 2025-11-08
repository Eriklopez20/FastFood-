<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Table;
use App\Models\Product;
use App\Models\SaleDetail;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SaleController extends Controller
{
    public function index()
    {
        $tables = Table::with(['sales' => function ($q) {
            $q->where('status', 'pendiente');
        }])->get();

        $user = Auth::user();
        $pedidosListos = 0;

        if ($user && $user->hasRole('Mesero')) {
            $pedidosListos = SaleDetail::where('status', 'preparado')
                ->whereHas('sale', fn($q) => $q->where('mesero_id', $user->id))
                ->count();
        }

        // ✅ Guardamos el contador en sesión
        session(['pedidosListos' => $pedidosListos]);

        return view('sales.index', compact('tables'));
    }

    public function create(Request $request)
    {
        $tables = Table::all();
        $methods = PaymentMethod::all();

        // Si el usuario es admin, obtener todos los meseros
        $meseros = [];
        if (auth()->user()->hasRole('Admin')) {
            $meseros = \App\Models\User::role('Mesero')->get();
        }

        $selectedTable = $request->get('table_id'); // 👈 Capturamos la mesa seleccionada

        return view('sales.create', compact('tables', 'methods', 'meseros', 'selectedTable'));
    }



    public function store(Request $request)
    {
        $request->validate([
            'table_id' => 'required|exists:tables,id',
        ]);

        $user = auth()->user();

        $sale = Sale::create([
            'table_id' => $request->table_id,
            'user_id' => $user->id,
            'mesero_id' => $user->hasRole('Admin')
                ? $request->mesero_id
                : ($user->hasRole('Mesero') ? $user->id : null),
            'payment_method_id' => null,
            'total' => 0,
            'status' => 'pendiente',
            'sale_date' => now(),
        ]);

        return redirect()->route('sales.show', $sale)
            ->with('success', 'Cuenta abierta correctamente.');
    }


    public function pay(Request $request, Sale $sale)
    {
        // ✅ Solo Admin o Cajero pueden pagar
        if (!auth()->user()->hasAnyRole(['Admin', 'Cajero'])) {
            abort(403, 'No tienes permisos para realizar pagos.');
        }

        $request->validate([
            'payment_method_id' => 'required|exists:payment_methods,id',
        ]);

        $sale->update([
            'status' => 'pagada',
            'payment_method_id' => $request->payment_method_id,
        ]);

        // ✅ Descontar stock
        foreach ($sale->details as $detail) {
            $detail->product->decrement('stock', $detail->quantity);
        }

        return redirect()->route('sales.index')->with('success', 'Cuenta pagada correctamente.');
    }

    public function destroy(Sale $sale)
    {
        // ✅ Solo Admin o Cajero pueden eliminar
        if (!auth()->user()->hasAnyRole(['Admin', 'Cajero'])) {
            abort(403, 'No tienes permisos para eliminar cuentas.');
        }

        $sale->update(['status' => 'eliminada']);
        return redirect()->route('sales.index')->with('success', 'Cuenta eliminada.');
    }

    public function show(Sale $sale)
    {
        $products = Product::all();
        $methods = PaymentMethod::all();
        return view('sales.show', compact('sale', 'products', 'methods'));
    }

    public function addProduct(Request $request, Sale $sale)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);

        // ✅ Validar stock disponible
        if ($request->quantity > $product->stock) {
            return back()->with('error', 'No hay suficiente stock para este producto.');
        }

        // ✅ Siempre crear un nuevo detalle, incluso si el producto ya existe en la venta
        SaleDetail::create([
            'sale_id' => $sale->id,
            'product_id' => $product->id,
            'quantity' => $request->quantity,
            'price' => $product->price,
            'subtotal' => $product->price * $request->quantity,
            'status' => 'pendiente', // 👈 importante para control de cocina
        ]);

        // ✅ Actualizar total de la venta
        $sale->update(['total' => $sale->details->sum('subtotal')]);

        return back()->with('success', 'Producto agregado correctamente.');
    }

    public function updateDetail(Request $request, SaleDetail $detail)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $product = $detail->product;

        if ($request->quantity > $product->stock) {
            return back()->with('error', 'La cantidad excede el stock disponible.');
        }

        $detail->update([
            'quantity' => $request->quantity,
            'subtotal' => $request->quantity * $detail->price,
        ]);

        // ✅ Actualizar total de la venta
        $detail->sale->update(['total' => $detail->sale->details->sum('subtotal')]);

        return back()->with('success', 'Cantidad actualizada correctamente.');
    }

    public function deleteDetail(SaleDetail $detail)
    {
        $sale = $detail->sale;
        $detail->delete();

        // ✅ Actualizar total de la venta
        $sale->update(['total' => $sale->details->sum('subtotal')]);

        return back()->with('success', 'Producto eliminado de la cuenta.');
    }

    public function kitchen()
    {
        // ✅ Mostrar solo los productos pendientes o preparados (no entregados)
        $sales = Sale::with(['table', 'details.product'])
            ->whereHas('details', function ($q) {
                $q->where('commanded', true)
                    ->whereIn('status', ['pendiente', 'preparado']);
            })
            ->get();


        return view('kitchen.orders', compact('sales'));
    }


    public function updateItemStatus(Request $request, SaleDetail $detail)
    {
        $request->validate([
            'status' => 'required|in:pendiente,preparado,entregado',
        ]);

        $detail->update(['status' => $request->status]);

        return back()->with('success', 'Estado de producto actualizado correctamente.');
    }

    // 🧾 Mostrar los pedidos preparados del mesero actual
    public function readyOrders()
    {
        $user = auth()->user();

        $sales = Sale::with(['table', 'mesero', 'details.product'])
            ->where('mesero_id', $user->id)
            ->whereHas('details', function ($q) {
                $q->where('status', 'preparado');
            })
            ->where('status', 'pendiente')
            ->get();

        $user = Auth::user();
        $pedidosListos = 0;

        if ($user && $user->hasRole('Mesero')) {
            $pedidosListos = SaleDetail::where('status', 'preparado')
                ->whereHas('sale', fn($q) => $q->where('mesero_id', $user->id))
                ->count();
        }

        // ✅ Guardamos el contador en sesión
        session(['pedidosListos' => $pedidosListos]);

        return view('waiter.orders_ready', compact('sales'));
    }

    // ✅ Marcar producto como entregado
    public function markDelivered(SaleDetail $detail)
    {
        if ($detail->status !== 'preparado') {
            return back()->with('error', 'Solo puedes marcar productos preparados.');
        }

        $user = Auth::user();
        $pedidosListos = 0;

        if ($user && $user->hasRole('Mesero')) {
            $pedidosListos = SaleDetail::where('status', 'preparado')
                ->whereHas('sale', fn($q) => $q->where('mesero_id', $user->id))
                ->count();
        }

        // ✅ Guardamos el contador en sesión
        session(['pedidosListos' => $pedidosListos]);

        $detail->update(['status' => 'entregado']);
        return back()->with('success', 'Producto marcado como entregado.');
    }

    // ✅ Enviar a cocina los productos pendientes
    public function command(Sale $sale)
    {
        $pendientes = $sale->details()->where('commanded', false)->get();

        if ($pendientes->isEmpty()) {
            return back()->with('error', 'No hay productos nuevos para comandar.');
        }

        // Marcamos los productos como comandados
        foreach ($pendientes as $detail) {
            $detail->update(['commanded' => true, 'status' => 'pendiente']);
        }

        return back()->with('success', 'Productos enviados a cocina correctamente.');
    }
}
