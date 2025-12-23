<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Project::query();
            return \Yajra\DataTables\Facades\DataTables::of($query)->make(true);
        }
        return view('pages.project.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.project.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(\Illuminate\Http\Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'overview' => 'required|string',
            'challenge' => 'nullable|string',
            'solution' => 'nullable|string',
            'project_date' => 'required|date',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data['slug'] = \Illuminate\Support\Str::slug($request->title);
        $data['image'] = $request->file('image')->store('assets/project', 'public');

        Project::create($data);

        return redirect()->route('project.index')->with('toast', 'showToast("Data berhasil disimpan")');
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project $project)
    {
        return view('pages.project.edit', compact('project'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(\Illuminate\Http\Request $request, Project $project)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'overview' => 'required|string',
            'challenge' => 'nullable|string',
            'solution' => 'nullable|string',
            'project_date' => 'required|date',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data['slug'] = \Illuminate\Support\Str::slug($request->title);

        if ($request->hasFile('image')) {
            $path = "assets/project/";
            if ($project->image) {
                // Check if image path already contains the folder, if so just basename it
                // But simplified logic: just delete old file if exists
                \Illuminate\Support\Facades\Storage::disk('public')->delete($project->image);
            }
            $data['image'] = $request->file('image')->store($path, 'public');
        }

        $project->update($data);

        return redirect()->route('project.index')->with('toast', 'showToast("Data berhasil diupdate")');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project)
    {
        if ($project->image) {
             \Illuminate\Support\Facades\Storage::disk('public')->delete($project->image);
        }
        $project->delete();
        return redirect()->route('project.index')->with('toast', 'showToast("Data berhasil dihapus")');
    }
}
