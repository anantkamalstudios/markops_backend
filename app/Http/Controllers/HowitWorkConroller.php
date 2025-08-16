<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HowItWork;

class HowitWorkConroller extends Controller
{
    public function index()
    {
        // The single heading
        $heading = HowItWork::where('type', 'heading')->first();

        // The 3 steps
        $steps = HowItWork::where('type', 'step')->orderBy('position')->get();

        return view('cms.howitwork.view', compact('heading', 'steps'));
    }

    public function storeOrUpdate(Request $request)
    {
        // Determine what we are updating
        if ($request->has('section') && $request->section === 'heading') {
            // Only heading
            $request->validate([
                'heading' => 'required|string|max:255',
            ]);

            $heading = HowItWork::where('type', 'heading')->first();
            if (!$heading) {
                $heading = new HowItWork();
                $heading->type = 'heading';
            }

            $heading->title = $request->heading;
            $heading->save();

            return redirect()->route('cms.howitwork.view')->with('success', 'Heading saved successfully.');

        } elseif ($request->has('section') && $request->section === 'step') {
            // One of the steps
            $request->validate([
                'step_id' => 'nullable|exists:how_it_works,id',
                'title' => 'required|string|max:255',
                'paragraph' => 'required|string',
                'position' => 'required|integer|min:1|max:3',
            ]);

            $step = $request->step_id 
                ? HowItWork::findOrFail($request->step_id)
                : HowItWork::where('type', 'step')->where('position', $request->position)->first();

            if (!$step) {
                $step = new HowItWork();
                $step->type = 'step';
                $step->position = $request->position;
            }

            $step->title = $request->title;
            $step->paragraph = $request->paragraph;
            $step->save();

            return redirect()->route('cms.howitwork.view')->with('success', 'Step saved successfully.');
        }

        return redirect()->route('cms.howitwork.view')->with('error', 'Invalid action.');
    }


}