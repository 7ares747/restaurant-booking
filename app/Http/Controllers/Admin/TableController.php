<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Table;
use Illuminate\Http\Request;

class TableController extends Controller
{
    public function index()
    {
        $tables = Table::orderBy('id', 'desc')->paginate(5);
        return view('admin.table.index', compact('tables'));
    }
    public function create()
    {
        return view('admin.table.create');
    }
    public function store(Request $request)
    {
        $validated =$request->validate([
            'number' => 'required|string|unique:tables,number|max:50',
            'seats'=>'required|integer|min:1|max:4',
            'description'=>'nullable|string|max:255',
            'is_active'=>'nullable|boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        Table::create($validated);

        return redirect()->route('admin.table.index')->with('success', 'Столик был успешно создан');
    }
    public function show(Table $table)
    {
        return view('admin.table.show', compact('table'));
    }
    public function edit(Table $table)
    {
        return view('admin.table.edit', compact('table'));
    }
    public function update(Request $request, Table $table)
    {
        $validated =$request->validate([
            'number'=>'required|string|unique:tables,number,' . $table->id,
            'seats'=>'required|integer|min:1|max:4',
            'description'=>'nullable|string|max:255',
            'is_active'=>'nullable|boolean',
        ]);
        $validated['is_active'] = $request->has('is_active');

        $table->update($validated);

        return redirect()->route('admin.table.index')->with('success', 'Столик обновлен');
    }

    public function destroy(Table $table)
    {
        if($table->bookings()->exists()){
            return back()->with('error', 'Нельзя удалить столик, который находится в брони');
        }
        $table->delete();

        return redirect()->route('admin.table.index')->with('success', 'Столик удален');
    }
}
