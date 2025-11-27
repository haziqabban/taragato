<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAgentRequest;
use App\Http\Requests\UpdateAgentRequest;
use App\Models\Agent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AgentController extends Controller
{
    public function index()
    {
        $agents = Agent::latest()->paginate(12);
        return view('admin.agent.index', compact('agents'));
    }

    public function create()
    {
        return view('admin.agent.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'nullable|string|max:255',
            'email'      => 'required|email|unique:agents,email',
            'phone_number' => 'nullable|string|max:30',
            'password'   => 'required|confirmed|min:6',
        ]);

        // create agent
        Agent::create([
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'email' => $validated['email'],
            'phone_number' => $validated['phone_number'] ?? null,
            'password' => bcrypt($validated['password']),
        ]);

        return redirect()->route('agents.index')->with('success', 'Agent created successfully!');
    }


    public function edit(Agent $agent)
    {
        return view('admin.agent.edit', compact('agent'));
    }

    public function update(Request $request, $id)
    {
        $agent = Agent::findOrFail($id);

        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'nullable|string|max:255',
            'email'      => 'required|email|unique:agents,email,' . $agent->id,
            'phone_number' => 'nullable|string|max:30',
            'avatar'     => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
            'password'   => 'nullable|confirmed|min:6',
            'facebook'   => 'nullable|url',
            'twitter'    => 'nullable|url',
            'google'     => 'nullable|url',
            'linkedin'   => 'nullable|url',
            'bio'        => 'nullable|string',
            'age'        => 'nullable|integer',
            'gender'     => 'nullable|string',
            'date_of_birth' => 'nullable|date',
        ]);

        // handle avatar upload
        if ($request->hasFile('avatar')) {
            $path = $request->file('avatar')->store('agents', 'public');
            $validated['avatar'] = $path;
        }

        // only update password if provided
        if (!empty($validated['password'])) {
            $validated['password'] = bcrypt($validated['password']);
        } else {
            unset($validated['password']);
        }

        $validated['active'] = $request->has('active') ? 1 : 0;

        $agent->update($validated);

        return redirect()->route('agents.index')->with('success', 'Agent updated successfully!');
    }


    public function destroy(Agent $agent)
    {
        $agent->delete();
        return redirect()->route('admin.agent.index')->with('success', 'Agent deleted.');
    }
}
