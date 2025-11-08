<?php

namespace App\Http\Controllers;

use App\Models\PaymentMethod;
use Illuminate\Http\Request;

class PaymentMethodController extends Controller
{
    public function index()
    {
        $methods = PaymentMethod::orderBy('id', 'desc')->paginate(10);
        return view('payment_methods.index', compact('methods'));
    }

    public function create()
    {
        return view('payment_methods.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:50|unique:payment_methods,name',
            'description' => 'nullable|max:150',
        ]);

        PaymentMethod::create($request->all());

        return redirect()->route('payment_methods.index')
                         ->with('success', 'Método de pago agregado correctamente.');
    }

    public function edit(PaymentMethod $payment_method)
    {
        return view('payment_methods.edit', compact('payment_method'));
    }

    public function update(Request $request, PaymentMethod $payment_method)
    {
        $request->validate([
            'name' => 'required|max:50|unique:payment_methods,name,' . $payment_method->id,
            'description' => 'nullable|max:150',
        ]);

        $payment_method->update($request->all());

        return redirect()->route('payment_methods.index')
                         ->with('success', 'Método de pago actualizado correctamente.');
    }

    public function destroy(PaymentMethod $payment_method)
    {
        $payment_method->delete();

        return redirect()->route('payment_methods.index')
                         ->with('success', 'Método de pago eliminado correctamente.');
    }
}
