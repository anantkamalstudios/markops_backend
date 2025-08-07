<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class ClientsController extends Controller
{
    // Show all clients
    public function view()
    {
        $clients = Client::all();
        return view('cms.clients.view', compact('clients'));
    }

    // Show create form
    public function create()
    {
        return view('cms.clients.create');
    }

    // Store new client
    public function store(Request $request)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    $imageName = null;

    if ($request->hasFile('image')) {
        $imageName = time() . '_' . uniqid() . '.' . $request->image->extension();
        $request->image->move(public_path('uploads/clients'), $imageName);
    }

    \App\Models\Client::create([
        'title' => $request->title,
        'image' => $imageName,
    ]);

    return redirect()->back()->with('success', 'Client added successfully!');
}

    // Show edit form
    public function edit($id)
    {
        $client = Client::findOrFail($id);
        return view('cms.clients.edit', compact('client'));
    }


     public function update(Request $request, $id)
    {
        // Validate incoming data
        $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Fetch client
        $client = Client::findOrFail($id);
        $client->title = $request->input('title');

        if ($request->hasFile('image')) {
        // Delete old image if exists
        if ($client->image && file_exists(public_path($client->image))) {
            unlink(public_path($client->image));
        }

        $file = $request->file('image');
        $filename = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('uploads/clients'), $filename);
        $client->image = 'uploads/clients/' . $filename;
    }

        // Save changes
        $client->save();

        return redirect()->route('cms.clients.view')->with('success', 'Client updated successfully!');
    }

    // Delete client
    public function delete($id)
    {
        $client = Client::findOrFail($id);

        if ($client->image && File::exists(public_path($client->image))) {
            File::delete(public_path($client->image));
        }

        $client->delete();

        return redirect()->route('cms.clients.view')->with('success', 'Client deleted successfully!');
    }
}