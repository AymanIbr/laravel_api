<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $blogs = Blog::where('user_id', request()->user()->id)->orderBy("id", "DESC")
            ->paginate(10);
        return view('blog.index', compact('blogs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('blog.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data =  $request->validate([
            'title' => 'required|string',
            'description' => 'required|string',
            'image' => 'required|image'
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('uploads', 'custom');
            $data['image'] = $path;
        }

        $data['user_id'] = request()->user()->id;
        Blog::create($data);

        return to_route('blogs.index')->with('success', 'Blog Created Successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Blog $blog)
    {
        return view('blog.show', compact('blog'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Blog $blog)
    {
        return view('blog.edit', compact('blog'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Blog $blog)
    {
        $data =  $request->validate([
            'title' => 'required|string',
            'description' => 'required|string',
            'image' => 'nullable|image'
        ]);

        if ($request->hasFile('image')) {

            if ($blog->image && Storage::disk('public')->exists($blog->image)) {
                Storage::disk('public')->delete($blog->image);
            }
            $path = $request->file('image')->store('uploads', 'custom');
            $data['image'] = $path;
        }

        $data['user_id'] = request()->user()->id;
        $blog->update($data);

        return to_route('blogs.index')->with('success', 'Blog Updated Successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Blog $blog)
    {
        if ($blog->image && Storage::disk('public')->exists($blog->image)) {
            Storage::disk('public')->delete($blog->image);
        }

        $blog->delete();
        return to_route('blogs.index')->with('success', 'Blog Deleted Successfully!');
    }
}
