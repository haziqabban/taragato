<?php

namespace App\Http\Controllers;

use App\Models\Plant;
use App\Models\Species;
use App\Models\PlantEntry;
use Illuminate\Http\Request;

class PlantEntryController extends Controller
{
    public function index(Request $request)
    {
        $plants   = Plant::orderBy('name')->get();
        $species  = Species::orderBy('name')->get();

        $query = PlantEntry::with(['plant', 'species']);

        if ($request->filled('plant_id')) {
            $query->where('plant_id', $request->plant_id);
        }

        if ($request->filled('species_id')) {
            $query->where('species_id', $request->species_id);
        }

        if ($request->filled('entry_code')) {
            $query->where('entry_code', 'like', '%' . $request->entry_code . '%');
        }

        $entries = $query->latest()->paginate(20);

        // Stats: kitne plants, kitni species, kitni entries
        $stats = [
            'total_plants'   => Plant::count(),
            'total_species'  => Species::count(),
            'total_entries'  => PlantEntry::count(),
        ];

        // Plant-wise category counts
        $plantsSummary = Plant::withCount(['species', 'entries'])->get();

        return view('admin.plants.entries.index', compact(
            'entries',
            'plants',
            'species',
            'stats',
            'plantsSummary'
        ));
    }

    public function create()
    {
        $plants = Plant::orderBy('name')->get();
        return view('admin.plants.entries.create', compact('plants'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'plant_id'        => 'required|exists:plants,id',
            'species_id'      => 'nullable|exists:species,id',
            'location'        => 'nullable|string|max:255',
            'notes'           => 'nullable|string',
            'remaining_count' => 'nullable|integer|min:0',
        ]);
        
        PlantEntry::create($request->only(
            'plant_id',
            'species_id',
            'location',
            'notes',
            'remaining_count'
        ));

        return redirect()
            ->route('plant-entries.index')
            ->with('success', 'Plant entry added successfully.');
    }
}

