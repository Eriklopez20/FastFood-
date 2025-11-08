<?php

namespace App\Http\Controllers;

use App\Models\Table;
use Illuminate\Http\Request;

class TableController extends Controller
{
    public function index()
    {
        $tables = Table::orderBy('id', 'asc')->paginate(10);
        return view('tables.index', compact('tables'));
    }

    public function create()
    {
        return view('tables.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:50|unique:tables,name',
            'description' => 'nullable|max:150',
        ]);

        Table::create($request->all());

        return redirect()->route('tables.index')
                         ->with('success', 'Mesa registrada correctamente.');
    }

    public function edit(Table $table)
    {
        return view('tables.edit', compact('table'));
    }

    public function update(Request $request, Table $table)
    {
        $request->validate([
            'name' => 'required|max:50|unique:tables,name,' . $table->id,
            'description' => 'nullable|max:150',
        ]);

        $table->update($request->all());

        return redirect()->route('tables.index')
                         ->with('success', 'Mesa actualizada correctamente.');
    }

    public function destroy(Table $table)
    {
        $table->delete();

        return redirect()->route('tables.index')
                         ->with('success', 'Mesa eliminada correctamente.');
    }
}
