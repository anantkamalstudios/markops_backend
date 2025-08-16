<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Plan;

class PlanController extends Controller
{
    public function index(Request $request)
    {
        $items = Plan::all();
        $editItem = null;

        if ($request->has('edit')) {
            $editItem = Plan::findOrFail($request->edit);
        }

        return view('cms.plan.view', compact('items', 'editItem'));
    }

    // public function storeOrUpdate(Request $request)
    // {
    //     $request->validate([
    //         'type' => 'required|in:monthly,yearly',
    //         'title' => 'required|string|max:255',
    //         'price' => 'required|numeric',
    //         'description' => 'nullable|string',
    //         'features' => 'nullable|string',
    //         'id' => 'nullable|exists:plans,id',
    //     ]);

    //     $item = $request->id ? Plan::findOrFail($request->id) : new Plan();

    //     $item->type = $request->type;
    //     $item->title = $request->title;
    //     $item->price = $request->price;
    //     $item->description = $request->description;
    //     $item->features = $request->features; // single Summernote field → string

    //     $item->save();

    //     return redirect()->route('cms.plan.view')->with('success', 'Plan saved successfully.');
    // }

    public function storeOrUpdate(Request $request)
{
    $request->validate([
        'plan_name' => 'required|string|max:255',
        'payment_option' => 'nullable|string|max:255', // optional
        'monthly_price' => 'nullable|numeric',
        'yearly_price' => 'nullable|numeric',
        'description' => 'nullable|string',
        'features' => 'nullable|string',
        'id' => 'nullable|exists:plans,id',
    ]);

    $item = $request->id ? Plan::findOrFail($request->id) : new Plan();

    $item->plan_name = $request->plan_name;       // New: Plan name
    $item->payment_option = $request->payment_option; // New: Payment option
    $item->monthly_price = $request->monthly_price ?? 0;
    $item->yearly_price = $request->yearly_price ?? 0;
    $item->description = $request->description;
    $item->features = $request->features; // single Summernote string

    $item->save();

    return redirect()->route('cms.plan.view')->with('success', 'Plan saved successfully.');
}


    public function delete(Request $request)
    {
        $request->validate(['id' => 'required|exists:plans,id']);
        $item = Plan::findOrFail($request->id);
        $item->delete();

        return redirect()->route('cms.plan.view')->with('success', 'Plan deleted.');
    }
}