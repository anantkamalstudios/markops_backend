<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use PDF;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports');
    }

    public function generate(Request $request)
    {
        $data = ['title' => 'Sample Report', 'content' => 'This is a sample PDF report.'];
        $pdf = PDF::loadView('reports.sample', $data);
        return $pdf->download('report.pdf');
    }
}
