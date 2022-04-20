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
        // Retrieve the currently authenticated user...
        $user = Auth::user();

        // Retrieve the currently authenticated user's ID...
        $id = Auth::check();
        $details = campdetail::all();
        $regnumbers=[];
        foreach($details as $rows)
        {
          array_push($regnumbers,$rows['regno']);
          $asd= $rows['regno'];
          //echo "$asd<br>";
        }
      $grp=new group_data;
      $grp->group_name='example1';
      $grp->group_users=serialize($regnumbers);
      $grp->save();

      return view('scholarship',['registernumbers'=>$regnumbers]);
    }
}
