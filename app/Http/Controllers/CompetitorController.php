<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Competitor;

class CompetitorController extends Controller
{
    // public function index()
    // {
    //     $competitors = Competitor::all();
    //     return view('cms.competitor.view', compact('competitors'));
    //         }
    
    public function index(Request $request)
{
    $competitors = Competitor::all();

    $editCompetitor = null;
    if ($request->has('edit')) {
        $editCompetitor = Competitor::find($request->input('edit'));
    }

    return view('cms.competitor.view', compact('competitors', 'editCompetitor'));
}


    public function storeOrUpdate(Request $request)
    {
        $validated = $request->validate([
            'featuretool' => 'required|string|max:255',
            'adcreativelibrary' => 'required|string|max:255',
            'bigspysocialpeta' => 'required|string|max:255',
            'adspypowersdspy' => 'required|string|max:255',
            'markops' => 'required|string|max:255',
        ]);

        Competitor::updateOrCreate(
            ['id' => $request->input('id')],
            $validated
        );

        return redirect()->route('cms.competitor.view')->with('success', 'Data saved successfully.');
    }
    
    



    
    public function delete(Request $request)
{
    $id = $request->input('id');

    $competitor = Competitor::find($id);
    if ($competitor) {
        $competitor->delete();
        return redirect()->route('cms.competitor.view')->with('success', 'Competitor deleted successfully.');
    }

    return redirect()->route('cms.competitor.view')->with('error', 'Competitor not found.');
}
    
}