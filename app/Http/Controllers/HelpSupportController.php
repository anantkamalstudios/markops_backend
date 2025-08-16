<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth; 
use Illuminate\Support\Facades\Validator;

class HelpSupportController extends Controller
{
    public function help()
    {
        return view('help_support.index');
    }


}