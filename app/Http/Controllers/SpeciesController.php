<?php

namespace App\Http\Controllers;

use App\Models\Species;
use App\Models\Plant;
use Illuminate\Http\Request;

class SpeciesController extends Controller
{

    public function index(Request $request)
    {
        $plants = Plant::orderBy('name')->get();

        $query = Species::with('plant')->orderBy('name');

        if ($request->filled('plant_id')) {
            $query->where('plant_id', $request->plant_id);
        }

        $species = $query->paginate(20);

        return view('admin.plants.species.index', compact('species', 'plants'));
    }

    public function create()
    {
        $plants = Plant::orderBy('name')->get();
        return view('admin.plants.species.create', compact('plants'));
    }

    // SAVE NEW
    
    public function store(Request $request)
    {
        $request->validate([
            'plant_id' => 'required|exists:plants,id',
            'name'     => 'required|string|max:255',
            'size'     => 'nullable|string|max:100',
            'count'    => 'nullable|integer|min:0',
            // 'code'   -> user se nahi lenge, auto hoga
        ]);

        $species = Species::create([
            'plant_id' => $request->plant_id,
            'name'     => $request->name,
            'size'     => $request->size,
            'count'    => $request->count,
            'code'     => Species::generateCode(),
        ]);

        return redirect()
            ->route('species.index')
            ->with('success', 'Species created successfully.');
    }

    public function edit(Species $species)
    {
        $plants = Plant::orderBy('name')->get();
        return view('admin.plants.species.edit', compact('species', 'plants'));
    }

    public function update(Request $request, Species $species)
    {
        $request->validate([
            'plant_id' => 'required|exists:plants,id',
            'name'     => 'required|string|max:255',
            'code'     => 'nullable|string|max:50',
        ]);

        $species->update($request->only('plant_id', 'name', 'code'));

        return redirect()
            ->route('species.index')
            ->with('success', 'Species updated successfully.');
    }

    public function destroy(Species $species)
    {
        $species->delete();

        return redirect()
            ->route('species.index')
            ->with('success', 'Species deleted successfully.');
    }

    public function byPlant($plantId)
    {
        $species = Species::where('plant_id', $plantId)
            ->orderBy('name')
            ->get(['id', 'name']);

        return response()->json($species);
    }
}

