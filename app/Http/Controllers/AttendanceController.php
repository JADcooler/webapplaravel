<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\group_data;
use App\Models\turnout;

class AttendanceController extends Controller
{
    //
    function index()
    {
      $x=group_data::all();
      return view('turnup',['groupdata'=>$x]);
    }

    function postindex(Request $request)
    {

      $x=group_data::all();
      if($request->group_name=="CGEMPTY")
      {
        return view('turnup',['groupdata'=>$x]);
      }
      else
      {
        $groupdata=group_data::where('group_name',$request->group_name)->first();
        $gs=$groupdata->group_users;
        return view('turnoutlist',['groupstring'=>$gs,'group_name'=>$request->group_name]);
      }
    }

    function entryindex(request $request)
    {

      $reqs=$request->all();
      $string="";
      foreach($reqs as $key=>$value)
      {
        //echo "$key&nbsp;$value<br>";
        if($key != "date" and $key!="group_name")
        {
          $string.=$value;
        }
      }

      //echo "final string is $string";

      $trn = new turnout;
      $trn->date=$request->date;
      $trn->group=$request->group_name;
      $trn->attendance_string=$string;
      $trn->save();
      return view('success',['message'=>'Attendance saved succesfully!']);

    }
}
