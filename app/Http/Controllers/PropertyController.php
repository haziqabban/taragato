<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\StorePropertyRequest;
use App\Http\Requests\UpdatePropertyRequest;

class PropertyController extends Controller
{
    public function index()
    {
        $properties = Property::latest()->paginate(12);
        return view('admin.properties.index', compact('properties'));
    }

    public function create()
    {
        return view('admin.properties.create');
    }

    public function store(StorePropertyRequest $request)
    {
        $data = $request->validated();
        $data['active'] = $request->boolean('active');

        // cover
        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('properties', 'public');
        }

        // gallery
        if ($request->hasFile('gallery')) {
            $paths = [];
            foreach ($request->file('gallery') as $file) {
                $paths[] = $file->store('properties', 'public');
            }
            $data['gallery'] = $paths;
        }

        $property = Property::create($data);

        return redirect()->route('properties.index')->with('success', 'Property created successfully.');
    }

    public function show(Property $property)
    {
        return view('admin.properties.show', compact('property'));
    }

    public function edit(Property $property)
    {
        return view('admin.properties.edit', compact('property'));
    }

    public function update(UpdatePropertyRequest $request, Property $property)
    {
        $data = $request->validated();
        $data['active'] = $request->boolean('active');

        // cover
        if ($request->hasFile('cover_image')) {
            if ($property->cover_image) Storage::disk('public')->delete($property->cover_image);
            $data['cover_image'] = $request->file('cover_image')->store('properties', 'public');
        }

        // append new gallery items if any
        if ($request->hasFile('gallery')) {
            $existing = $property->gallery ?? [];
            foreach ($request->file('gallery') as $file) {
                $existing[] = $file->store('properties', 'public');
            }
            $data['gallery'] = $existing;
        }

        $property->update($data);

        return redirect()->route('properties.index')->with('success', 'Property updated successfully.');
    }

    public function destroy(Property $property)
    {
        // delete files
        if ($property->cover_image) Storage::disk('public')->delete($property->cover_image);
        if (is_array($property->gallery)) {
            foreach ($property->gallery as $p) Storage::disk('public')->delete($p);
        }

        $property->delete();
        return redirect()->route('admin.properties.index')->with('success', 'Property deleted.');
    }
}

