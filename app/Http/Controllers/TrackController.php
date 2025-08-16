<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TrackModel;

class TrackController extends Controller
{
    public function index(Request $request)
    {
        $items = TrackModel::all();
        $editItem = null;

        if ($request->has('edit')) {
            $editItem = TrackModel::findOrFail($request->edit);
        }

        return view('cms.track.view', compact('items', 'editItem'));
    }

    public function storeOrUpdate(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'value' => 'required|string|max:255',
            'id' => 'nullable|exists:track,id',
        ]);

        $item = $request->id ? TrackModel::findOrFail($request->id) : new TrackModel();
        $item->title = $request->title;
        $item->value = $request->value;
        $item->save();

        return redirect()->route('cms.track.view')->with('success', 'Track stat saved.');
    }

    public function delete(Request $request)
    {
        $request->validate(['id' => 'required|exists:track,id']);
        Track::findOrFail($request->id)->delete();

        return redirect()->route('cms.track.view')->with('success', 'Track stat deleted.');
    }
}