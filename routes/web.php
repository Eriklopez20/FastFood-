<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\PaymentMethodController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\TableController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Models\SaleDetail;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('welcome');
});

// Grupo principal protegido con autenticación
Route::middleware(['auth:sanctum', config('jetstream.auth_session'), 'verified'])->group(function () {

    Route::get('/dashboard', function () {
        $user = Auth::user();
        $pedidosListos = 0;

        if ($user && $user->hasRole('Mesero')) {
            $pedidosListos = SaleDetail::where('status', 'preparado')
                ->whereHas('sale', fn($q) => $q->where('mesero_id', $user->id))
                ->count();
        }

        // ✅ Guardamos el contador en sesión
        session(['pedidosListos' => $pedidosListos]);

        return view('dashboard', compact('pedidosListos'));
    })->name('dashboard');


    // 🔴 ADMIN
    Route::middleware('role:Admin')->group(function () {
        Route::resource('categories', CategoryController::class);
        Route::resource('products', ProductController::class);
        Route::resource('tables', TableController::class);
        Route::resource('payment_methods', PaymentMethodController::class);

        // Inventario
        Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');
        Route::get('/inventory/manage', [InventoryController::class, 'manage'])->name('inventory.manage');
        Route::put('/inventory/update', [InventoryController::class, 'update'])->name('inventory.update');

        // Reportes
        Route::get('/reports/sales', [ReportController::class, 'salesReport'])->name('reports.sales');
        Route::get('/reports/sales/{id}', [ReportController::class, 'showSale'])->name('reports.sales.show');

        // Usuarios
        Route::resource('users', UserController::class);
    });

    // 🧍‍♂️ MESERO
    Route::middleware('role:Admin|Mesero')->group(function () {
        Route::get('/sales', [SaleController::class, 'index'])->name('sales.index');
        Route::get('/sales/create', [SaleController::class, 'create'])->name('sales.create');
        Route::post('/sales', [SaleController::class, 'store'])->name('sales.store');
        Route::get('/sales/{sale}', [SaleController::class, 'show'])->name('sales.show');
        Route::post('/sales/{sale}/add-product', [SaleController::class, 'addProduct'])->name('sales.addProduct');
        Route::post('/sales/details/{detail}/update', [SaleController::class, 'updateDetail'])->name('sales.updateDetail');
        Route::delete('/sales/details/{detail}/delete', [SaleController::class, 'deleteDetail'])->name('sales.deleteDetail');
        Route::get('/waiter/orders-ready', [SaleController::class, 'readyOrders'])->name('waiter.ordersReady');
        Route::post('/waiter/detail/{detail}/delivered', [SaleController::class, 'markDelivered'])->name('waiter.markDelivered');
        Route::post('/sales/{sale}/command', [SaleController::class, 'command'])->name('sales.command');

    });

    // 🍳 COCINA
    Route::middleware('role:Cocina')->group(function () {
        Route::get('/kitchen/orders', [SaleController::class, 'kitchen'])->name('kitchen.orders');
        Route::post('/kitchen/detail/{detail}/status', [SaleController::class, 'updateItemStatus'])->name('kitchen.updateStatus');
    });

    // 💰 CAJERO o ADMIN (puede pagar o cerrar cuentas)
    Route::middleware(['role:Admin|Cajero'])->group(function () {
        Route::post('/sales/{sale}/pay', [SaleController::class, 'pay'])->name('sales.pay');
        Route::delete('/sales/{sale}', [SaleController::class, 'destroy'])->name('sales.destroy');
    });
});
