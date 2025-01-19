<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Fact;

class FactController extends Controller
{
    public function index()
    {
        $facts = Fact::all();
        return view('dashboard.fact.index', compact('facts'));
    }

    public function create()
    {
        return view('facts.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'count' => 'required|integer',
            'icon' => 'required|string|max:255',
        ]);

        Fact::create($request->all());
        return redirect()->route('facts.index')->with('success', 'Fact created successfully.');
    }

    public function edit(Fact $fact)
    {
        return view('dashboard.fact.edit', compact('fact'));
    }

    public function update(Request $request, Fact $fact)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'count' => 'required|integer',
            'icon' => 'required|string|max:255',
        ]);

        $fact->update($request->all());
        return redirect()->route('facts.index')->with('success', 'Fact updated successfully.');
    }

    public function destroy(Fact $fact)
    {
        $fact->delete();
        return redirect()->route('facts.index')->with('success', 'Fact deleted successfully.');
    }
}
