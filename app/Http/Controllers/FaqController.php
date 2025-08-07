<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FaqModel;

class FaqController extends Controller
{
    public function index(Request $request)
    {
        // echo "FAQ Controller Index Method Called";
        // die;
        // Main FAQ content (1 row)
        $main = FaqModel::where('type', 'main')->first();

        // FAQ points (many)
        $points = FaqModel::where('type', 'point')->get();

        // Edit point if requested
        $editItem = null;
        if ($request->has('edit') && $request->edit) {
            $editItem = FaqModel::findOrFail($request->edit);
        }

        return view('cms.faq.view', compact('main', 'points', 'editItem'));
    }

    public function storeOrUpdate(Request $request)
    {
        if ($request->has('is_main')) {
            $request->validate([
                'title' => 'required|string|max:255',
                'subtitle' => 'nullable|string|max:255',
                'image1' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
                'image2' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            ]);

            $main = FaqModel::where('type', 'main')->first() ?? new FaqModel();
            $main->type = 'main';
            $main->title = $request->title;
            $main->subtitle = $request->subtitle;

            // Handle image1
            if ($request->hasFile('image1')) {
                if ($main->image1 && file_exists(public_path($main->image1))) {
                    unlink(public_path($main->image1));
                }
                $image1Name = time() . '_image1_' . $request->file('image1')->getClientOriginalName();
                $request->file('image1')->move(public_path('uploads/faq'), $image1Name);
                $main->image1 = 'uploads/faq/' . $image1Name;
            }

            // Handle image2
            if ($request->hasFile('image2')) {
                if ($main->image2 && file_exists(public_path($main->image2))) {
                    unlink(public_path($main->image2));
                }
                $image2Name = time() . '_image2_' . $request->file('image2')->getClientOriginalName();
                $request->file('image2')->move(public_path('uploads/faq'), $image2Name);
                $main->image2 = 'uploads/faq/' . $image2Name;
            }

            $main->save();

            return redirect()->route('cms.faq.view')->with('success', 'Main FAQ updated.');
        } else {
            $request->validate([
                'heading' => 'required|string|max:255',
                'paragraph' => 'required|string',
                'id' => 'nullable|exists:faq,id',
            ]);

            $point = $request->id ? FaqModel::findOrFail($request->id) : new FaqModel();
            $point->type = 'point';
            $point->heading = $request->heading;
            $point->paragraph = $request->paragraph;
            $point->save();

            return redirect()->route('cms.faq.view')->with('success', 'FAQ point saved.');
        }
    }

    public function delete(Request $request)
    {
        $request->validate(['id' => 'required|exists:faq,id']);

        $item = FaqModel::findOrFail($request->id);

        if ($item->type === 'point') {
            $item->delete();
        }

        return redirect()->route('cms.faq.view')->with('success', 'FAQ point deleted.');
    }
}