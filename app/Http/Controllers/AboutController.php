<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\About;

class AboutController extends Controller
{
    public function index(Request $request)
    {
        $about = About::first(); // Only one record

        return view('cms.about.view', compact('about'));
    }

    public function storeOrUpdate(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $about = About::first();  

        if (!$about) {
       
            $about = new About();
        }

        if ($request->hasFile('image')) {
            if ($about->image && file_exists(public_path($about->image))) {
                unlink(public_path($about->image));
            }

            $file = $request->file('image');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/about'), $filename);
            $about->image = 'uploads/about/' . $filename;
        }

        $about->title = $request->title;
        $about->description = $request->description;
        $about->save();

        $message = $about->wasRecentlyCreated ? 'About created successfully.' : 'About updated successfully.';

        return redirect()->route('cms.about.view')->with('success', $message);
    }

    public function delete()
    {
        $about = About::first();

        if (!$about) {
            return redirect()->route('cms.about.view')->with('error', 'No About record to delete.');
        }

        if ($about->image && file_exists(public_path($about->image))) {
            unlink(public_path($about->image));
        }

        $about->delete();

        return redirect()->route('cms.about.view')->with('success', 'About deleted successfully.');
    }
}