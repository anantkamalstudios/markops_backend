<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Hero;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage; 
class HeroController extends Controller
{
     public function view()
    {
        $heroes = Hero::all(); 
        return view('cms.hero.view', compact('heroes'));
    }

        public function create()
    {
        return view('cms.hero.create');
    }

        public function store(Request $request)
    {
    
        $request->validate([
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'greetings' => 'nullable|string|max:255',
            'title' => 'required|string|max:255',
            'paragraph' => 'nullable|string',
            'button_1_text' => 'nullable|string|max:255',
            'button_1_url' => 'nullable|url',
            'button_2_text' => 'nullable|string|max:255',
            'button_2_url' => 'nullable|url',
        ]);

    
        $imagePath = null;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/hero'), $filename);
            $imagePath = 'uploads/hero/' . $filename;
        }

        // ✅ Store in database
        Hero::create([
            'image' => $imagePath,
            'greetings' => $request->greetings,
            'title' => $request->title,
            'paragraph' => $request->paragraph,
            'button_1_text' => $request->button_1_text,
            'button_1_url' => $request->button_1_url,
            'button_2_text' => $request->button_2_text,
            'button_2_url' => $request->button_2_url,
        ]);

        return redirect()->route('cms.hero.view')->with('success', 'Hero created successfully.');
    }

     public function edit($id)
    {
        $hero = Hero::findOrFail($id);
        return view('cms.hero.edit', compact('hero'));
    }

    public function update(Request $request, $id)
{
    $hero = Hero::findOrFail($id);

    $request->validate([
        'greetings'     => 'required|string|max:255',
        'title'         => 'required|string|max:255',
        'paragraph'     => 'required|string',
        'button_1_text' => 'nullable|string|max:255',
        'button_1_url'  => 'nullable|url',
        'button_2_text' => 'nullable|string|max:255',
        'button_2_url'  => 'nullable|url',
        'image'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    if ($request->hasFile('image')) {
    $file = $request->file('image');
    \Log::info('Uploaded file original name: ' . $file->getClientOriginalName());

    if ($hero->image && file_exists(public_path($hero->image))) {
        \Log::info('Deleting old image: ' . public_path($hero->image));
        unlink(public_path($hero->image));
    }

    $filename = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
    $file->move(public_path('uploads/hero'), $filename);

    $hero->image = 'uploads/hero/' . $filename;

    \Log::info('New image path set: ' . $hero->image);
}


    $hero->greetings     = $request->greetings;
    $hero->title         = $request->title;
    $hero->paragraph     = $request->paragraph;
    $hero->button_1_text = $request->button_1_text;
    $hero->button_1_url  = $request->button_1_url;
    $hero->button_2_text = $request->button_2_text;
    $hero->button_2_url  = $request->button_2_url;

    $hero->save();

    return redirect()->route('cms.hero.view')->with('success', 'Hero section updated successfully.');
}


    public function delete($id)
    {
        $hero = Hero::findOrFail($id);
        $hero->delete();

        return redirect()->route('cms.hero.view')->with('success', 'Hero deleted successfully.');
    }
}