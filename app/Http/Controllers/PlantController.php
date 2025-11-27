<?php

namespace App\Http\Controllers;


use App\Models\Plant;
use Illuminate\Http\Request;

class PlantController extends Controller
{
    // LIST
    public function index()
    {
        $plants = Plant::withCount(['species', 'entries'])
            ->orderBy('name')
            ->paginate(20);

        return view('admin.plants.index', compact('plants'));
    }

    public function quickStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:plants,name',
            'code' => 'nullable|string|max:50|unique:plants,code',
        ]);

        $plant = Plant::create([
            'name' => $request->name,
            'code' => $request->code,
        ]);

        return response()->json([
            'success' => true,
            'plant'   => [
                'id'   => $plant->id,
                'name'=> $plant->name,
                'code'=> $plant->code,
            ],
        ]);
    }

    // ADD FORM
    public function create()
    {
        $plants = Plant::orderBy('name')->get();
         return view('admin.plants.create' ,compact('plants'));
    }

    // SAVE NEW
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:plants,name',
            'code' => 'nullable|string|max:50|unique:plants,code',
        ]);
        $code = $request->code;
        if (!$code) {
            $prefix = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $request->name), 0, 3));
            if (strlen($prefix) < 3) {
                $prefix = strtoupper(str_pad($prefix, 3, 'X'));
            }
            do {
                $random = strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 4));
                $generatedCode = $prefix . '_' . $random;
            } while (\App\Models\Plant::where('code', $generatedCode)->exists());
    
            $code = $generatedCode;
        }
        Plant::create([
            'name' => $request->name,
            'code' => $code,
        ]);
    
        return redirect()
            ->route('plants.index')
            ->with('success', 'Plant created successfully.');
    }
    

    // EDIT FORM
    public function edit(Plant $plant)
    {
        return view('admin.plants.edit', compact('plant'));
    }

    // UPDATE
    public function update(Request $request, Plant $plant)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:plants,name,' . $plant->id,
            'code' => 'nullable|string|max:50|unique:plants,code,' . $plant->id,
        ]);

        $plant->update($request->only('name', 'code'));

        return redirect()
            ->route('plants.index')
            ->with('success', 'Plant updated successfully.');
    }

    // DELETE
    public function destroy(Plant $plant)
    {
        $plant->delete();

        return redirect()
            ->route('plants.index')
            ->with('success', 'Plant deleted successfully.');
    }
}
