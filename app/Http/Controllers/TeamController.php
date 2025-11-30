<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Team;
use Illuminate\Support\Facades\Storage;

class TeamController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $teams = Team::orderBy('name') -> paginate(10);
        return view('teams.index', compact('teams'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('teams.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'city'     => 'nullable|string|max:255',
            'state'    => 'nullable|string|max:2',
            'stadium'  => 'nullable|string|max:255',
            'division' => 'nullable|in:A,B,C,D',
            'logo'     => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasfile('logo')){
            $path = $request->file('logo')->store('teams-logo', 'public');
            $validated['logo_path'] = $path;
        }

        Team::create($validated);

        return redirect()->route('teams.index')
            -> with('success', 'Time cadastrado com sucesso.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Team $team){
        return view('teams.edit', compact('team'));
    }

    /**
     * Update the specified resource in storage.
     */
    
     public function update(Request $request, Team $team){
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'city'     => 'nullable|string|max:255',
            'state'    => 'nullable|string|max:2',
            'stadium'  => 'nullable|string|max:255',
            'division' => 'nullable|in:A,B,C,D',
            'logo'     => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if($request->hasFile('logo')){
            if ($team->logo_path && Storage::disk('public')->exists($team->logo_path)){
                Storage::disk('public')->delete($team->logo_path);
            }
            $path = $request->file('logo')->store('teams-logo', 'public');
            $validated['logo_path'] = $path;
        }

        $team->update($validated);
        return redirect()->route('teams.index')
            ->with('success', 'O time foi atualizado com sucesso.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Team $team)
    {
        if ($team->logo_path && Storage::disk('public')->exists($team->logo_path)) {
            Storage::disk('public')->delete($team->logo_path);
        }

        $team->delete();

        return redirect()->route('teams.index')
            ->with('success', 'Time excluído com sucesso!');
    }
}
