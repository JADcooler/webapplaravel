<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\turnout;
use App\Models\group_data;
use App\Models\campdetail;
class ScholarshipController extends Controller
{
    //
    function index()
    {
    $alldetails=campdetail::all();
      return view('scholarship',['stuff'=>$alldetails]);
    }
}
