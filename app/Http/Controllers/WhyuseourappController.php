<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\WhyUseOurApp;

class WhyuseourappController extends Controller
{
    public function index(Request $request)
    {
        $heading = WhyUseOurApp::where('type', 'heading')->first();
        $features = WhyUseOurApp::where('type', 'feature')->get();

        $editItem = null;
        if ($request->has('edit') && $request->edit) {
            $editItem = WhyUseOurApp::findOrFail($request->edit);
        }
        
         return view('cms.whyuseourapp.view', compact('heading', 'features', 'editItem'));
    }

    // public function storeOrUpdate(Request $request)
    // {
    //     if ($request->has('is_heading')) {
    //         $request->validate([
    //             'title' => 'required|string|max:255',
    //         ]);

    //         WhyUseOurApp::updateOrCreate(
    //             ['type' => 'heading'],
    //             ['title' => $request->title]
    //         );

    //         return redirect()->route('cms.whyuseourapp.view')->with('success', 'Heading saved.');
    //     } else {
    //         $request->validate([
    //             'title' => 'required|string|max:255',
    //             'description' => 'required|string',
    //             'id' => 'nullable|exists:why_use_our_apps,id',
    //         ]);

    //         $feature = $request->id ? WhyUseOurApp::findOrFail($request->id) : new WhyUseOurApp();
    //         $feature->type = 'feature';
    //         $feature->title = $request->title;
    //         $feature->description = $request->description;
    //         $feature->save();

    //         return redirect()->route('cms.whyuseourapp.view')->with('success', 'Feature saved.');
    //     }
    // }

//     public function storeOrUpdate(Request $request)
// {
//     if ($request->has('is_heading')) {
//         $request->validate([
//             'title' => 'required|string|max:255',
//             'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
//         ]);

//         $data = ['title' => $request->title];

//         // Optional: handle image for heading if you want
//         if ($request->hasFile('image')) {
//             $imagePath = $request->file('image')->store('whyuseourapp', 'public');
//             $data['image'] = $imagePath;
//         }

//         WhyUseOurApp::updateOrCreate(
//             ['type' => 'heading'],
//             $data
//         );

//         return redirect()->route('cms.whyuseourapp.view')->with('success', 'Heading saved.');
//     } else {
//         $request->validate([
//             'title' => 'required|string|max:255',
//             'description' => 'required|string',
//             'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
//             'id' => 'nullable|exists:why_use_our_apps,id',
//         ]);

//         $feature = $request->id ? WhyUseOurApp::findOrFail($request->id) : new WhyUseOurApp();
//         $feature->type = 'feature';
//         $feature->title = $request->title;
//         $feature->description = $request->description;

//         // Handle image upload and delete old image if exists
//         if ($request->hasFile('image')) {
//             // Delete old image
//             if ($feature->image && \Storage::disk('public')->exists($feature->image)) {
//                 \Storage::disk('public')->delete($feature->image);
//             }

//             $feature->image = $request->file('image')->store('whyuseourapp', 'public');
//         }

//         $feature->save();

//         return redirect()->route('cms.whyuseourapp.view')->with('success', 'Feature saved.');
//     }
// }

public function storeOrUpdate(Request $request)
{
    if ($request->has('is_heading')) {
        $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = ['title' => $request->title];

        if ($request->hasFile('image')) {
            $oldHeading = WhyUseOurApp::where('type', 'heading')->first();
            if ($oldHeading && $oldHeading->image && file_exists(public_path($oldHeading->image))) {
                unlink(public_path($oldHeading->image));
            }

            $imageName = time() . '_' . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('uploads/whyuseourapp'), $imageName);

            $data['image'] = 'uploads/whyuseourapp/' . $imageName;
        }

        WhyUseOurApp::updateOrCreate(
            ['type' => 'heading'],
            $data
        );

        return redirect()->route('cms.whyuseourapp.view')->with('success', 'Heading saved.');
    } else {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'icon' => 'nullable|image|mimes:jpg,jpeg,png,svg,webp|max:1024',
            'id' => 'nullable|exists:why_use_our_apps,id',
        ]);

        $feature = $request->id ? WhyUseOurApp::findOrFail($request->id) : new WhyUseOurApp();
        $feature->type = 'feature';
        $feature->title = $request->title;
        $feature->description = $request->description;
        $feature->icon = $feature->icon ?? null; // ensure icon is nullable

        if ($request->hasFile('icon')) {
            if ($feature->icon && file_exists(public_path($feature->icon))) {
                unlink(public_path($feature->icon));
            }

            $iconName = time() . '_icon_' . $request->file('icon')->getClientOriginalName();
            $request->file('icon')->move(public_path('uploads/whyuseourapp/icons'), $iconName);

            $feature->icon = 'uploads/whyuseourapp/icons/' . $iconName;
        }

        $feature->save();

        return redirect()->route('cms.whyuseourapp.view')->with('success', 'Feature saved.');
    }
}




    public function delete(Request $request)
    {
        $request->validate(['id' => 'required|exists:why_use_our_apps,id']);

        $item = WhyUseOurApp::findOrFail($request->id);

        if ($item->type === 'feature') {
            $item->delete();
        }

        return redirect()->route('cms.whyuseourapp.view')->with('success', 'Feature deleted.');
    }
}