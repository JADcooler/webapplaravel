<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\turnout;
use App\Models\group_data;
class ScholarshipController extends Controller
{
    //
    function index()
    {
        // Retrieve the currently authenticated user...
        $user = Auth::user();

        // Retrieve the currently authenticated user's ID...
        $id = Auth::check();



      return view('scholarship');
    }
}
