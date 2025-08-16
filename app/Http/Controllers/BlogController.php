<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $items = Blog::orderBy('published_at', 'desc')->get();
        $editItem = null;

        if ($request->has('edit')) {
            $editItem = Blog::findOrFail($request->edit);
        }

        return view('cms.blog.view', compact('items', 'editItem'));
    }

    public function storeOrUpdate(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'tag' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'id' => 'nullable|exists:blogs,id',
        ]);

        $item = $request->id ? Blog::findOrFail($request->id) : new Blog();

        $item->title = $request->title;
        $item->tag = $request->tag;
        $item->description = $request->description;
        $item->author = 'Admin';
        $item->published_at = now();

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($item->image && file_exists(public_path($item->image))) {
                unlink(public_path($item->image));
            }

            $imageName = time() . '_' . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('uploads/blog'), $imageName);
            $item->image = 'uploads/blog/' . $imageName;
        }

        $item->save();

        return redirect()->route('cms.blog.view')->with('success', 'Blog saved successfully.');
    }

    public function delete(Request $request)
    {
        $request->validate(['id' => 'required|exists:blogs,id']);

        $item = Blog::findOrFail($request->id);

        // Delete image file
        if ($item->image && file_exists(public_path($item->image))) {
            unlink(public_path($item->image));
        }

        $item->delete();

        return redirect()->route('cms.blog.view')->with('success', 'Blog deleted successfully.');
    }
}