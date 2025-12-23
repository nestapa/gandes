<?php

namespace App\Http\Controllers;

use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class TeamController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Team::latest()->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->make(true);
        }
        return view('pages.team.index');
    }

    public function create()
    {
        return view('pages.team.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'facebook' => 'nullable|string|max:255',
            'twitter' => 'nullable|string|max:255',
            'linkedin' => 'nullable|string|max:255',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('assets/team', 'public');
        }

        Team::create($data);

        return redirect()->route('team.index')->with('success', 'Team created successfully.');
    }

    public function edit(Team $team)
    {
        return view('pages.team.edit', compact('team'));
    }

    public function update(Request $request, Team $team)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'facebook' => 'nullable|string|max:255',
            'twitter' => 'nullable|string|max:255',
            'linkedin' => 'nullable|string|max:255',
        ]);

        if ($request->hasFile('image')) {
            if ($team->image) {
                Storage::delete($team->image);
            }
            $data['image'] = $request->file('image')->store('assets/team', 'public');
        }

        $team->update($data);

        return redirect()->route('team.index')->with('success', 'Team updated successfully.');
    }

    public function destroy(Team $team)
    {
        if ($team->image) {
            Storage::delete($team->image);
        }
        $team->delete();
        return redirect()->route('team.index')->with('success', 'Team deleted successfully.');
    }
}
