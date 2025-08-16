<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth; 
use Illuminate\Support\Facades\Validator;

class UserTeamSettingsController extends Controller
{
    public function index()
    {
        return view('userteamsettings.index');
    }


}