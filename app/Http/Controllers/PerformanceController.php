<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Performance;

class PerformanceController extends Controller
{
    public function index(Request $request)
    {
        $performance = performance::first(); // Only one record

        return view('cms.performance.view', compact('performance'));
    }

    public function storeOrUpdate(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $performance = performance::first(); // Check if record exists

        if (!$performance) {
            // No record, so create new
            $performance = new performance();
        }

        if ($request->hasFile('image')) {
            if ($performance->image && file_exists(public_path($performance->image))) {
                unlink(public_path($performance->image));
            }

            $file = $request->file('image');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/performance'), $filename);
            $performance->image = 'uploads/performance/' . $filename;
        }

        $performance->title = $request->title;
        $performance->description = $request->description;
        $performance->save();

        $message = $performance->wasRecentlyCreated ? 'performance created successfully.' : 'performance updated successfully.';

        return redirect()->route('cms.performance.view')->with('success', $message);
    }

    public function delete()
    {
        $performance = performance::first();

        if (!$performance) {
            return redirect()->route('cms.performance.view')->with('error', 'No performance record to delete.');
        }

        if ($performance->image && file_exists(public_path($performance->image))) {
            unlink(public_path($performance->image));
        }

        $performance->delete();

        return redirect()->route('cms.performance.view')->with('success', 'performance deleted successfully.');
    }
}