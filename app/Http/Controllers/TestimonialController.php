<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TestimonialModel;

class TestimonialController extends Controller
{
    public function index(Request $request)
    {
        $items = TestimonialModel::all();
        $editItem = null;

        if ($request->has('edit')) {
            $editItem = TestimonialModel::findOrFail($request->edit);
        }

        return view('cms.testimonial.view', compact('items', 'editItem'));
    }

    public function storeOrUpdate(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'designation' => 'nullable|string|max:255',
            'rating' => 'required|integer|min:1|max:5',
            'paragraph' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'id' => 'nullable|exists:testimonials,id',
        ]);

        $item = $request->id ? TestimonialModel::findOrFail($request->id) : new TestimonialModel();
        $item->name = $request->name;
        $item->designation = $request->designation;
        $item->rating = $request->rating;
        $item->paragraph = $request->paragraph;

        if ($request->hasFile('image')) {
            if ($item->image && file_exists(public_path($item->image))) {
                unlink(public_path($item->image));
            }
            $fileName = time() . '_' . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('uploads/testimonials'), $fileName);
            $item->image = 'uploads/testimonials/' . $fileName;
        }

        $item->save();

        return redirect()->route('cms.testimonial.view')->with('success', 'Testimonial saved.');
    }

    public function delete(Request $request)
    {
        $request->validate(['id' => 'required|exists:testimonials,id']);
        $item = TestimonialModel::findOrFail($request->id);

        if ($item->image && file_exists(public_path($item->image))) {
            unlink(public_path($item->image));
        }

        $item->delete();

        return redirect()->route('cms.testimonial.view')->with('success', 'Testimonial deleted.');
    }
}