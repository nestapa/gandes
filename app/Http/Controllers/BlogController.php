<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Yajra\DataTables\DataTables;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Blog::query();
            return DataTables::of($query)->make();
        }

        return view('pages.blog.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.blog.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'image' => 'required|file|image|max:2048',
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'content' => 'required|string',
            'excerpt' => 'nullable|string',
        ]);

        $data = [
            'image' => $validated['image']->store('blogs', 'public'),
            'title' => $validated['title'],
            'slug' => Str::slug($validated['title']),
            'category' => $validated['category'],
            'content' => $validated['content'],
            'excerpt' => $validated['excerpt'] ?? Str::limit(strip_tags($validated['content']), 150),
            'comments_count' => rand(0, 10), // Random for now or 0
            'views' => rand(10, 1000), // Random for now
        ];

        Blog::create($data);

        return redirect()->route('blog.index')->with('toast', 'showToast("Data berhasil disimpan")');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $item = Blog::findOrFail($id);

        return view('pages.blog.edit', [
            'item'  =>  $item
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'content' => 'required|string',
            'excerpt' => 'nullable|string',
            'image' => 'nullable|file|image|max:2048',
        ]);

        $blog = Blog::findOrFail($id);

        $data = [
            'title' => $validated['title'],
            'slug' => Str::slug($validated['title']),
            'category' => $validated['category'],
            'content' => $validated['content'],
            'excerpt' => $validated['excerpt'] ?? Str::limit(strip_tags($validated['content']), 150),
        ];

        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $path = "blogs/";
            if ($blog->image) {
                $oldfile = $path . basename($blog->image);
                Storage::disk('public')->delete($oldfile);
            }
            $data['image'] = Storage::disk('public')->put($path, $request->file('image'));
        }

        $blog->update($data);

        return redirect()->route('blog.index')->with('toast', 'showToast("Data berhasil diupdate")');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $blog = Blog::findOrFail($id);

        if ($blog->image) {
            $path = "blogs/" . basename($blog->image);
            Storage::disk('public')->delete($path);
        }

        $blog->delete();

        return redirect()->back()->with('toast', 'showToast("Data berhasil dihapus")');
    }
}
