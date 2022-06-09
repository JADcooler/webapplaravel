<?php

namespace App\Http\Controllers;

use App\Models\Personal_detail;
use App\Models\discharged;
use App\Models\dropped;
use Illuminate\Http\Request;

class RemovebuttonController extends Controller
{
  function data(Request $request)
  {

    //dd($request);
    $okay=$request->input('selections');
    foreach($okay as $ok)
    {
      //echo $ok."<br>";
      //Personal_detail::where('regno', $ok)->delete();
    }
    return view('removedrows',['okay'=>$okay]);


  }

  function reason(Request $request)
  {
    //dd($request);

    $ds=new discharged;
    $dr=new dropped;
    $per = new Personal_detail;
    foreach($request->regnos as $ids)
    {
      if($request->dropdischarge=='discharged')
      {

        $ds->reason=$request->reason;
        $ds->regno=$ids;
        $a= Personal_detail::where('regno',$ids)->first();
        $ds->name=$a->name;
        $ds->save();
      }
      else
      {
        $dr->reason=$request->reason;
        $dr->regno=$ids;
        $a= Personal_detail::where('regno',$ids)->first();
        $dr->name=$a->name;
        $dr->save();
      }
      return view('success',['message'=>'Documented reasons for record deletion successfully!'] );
  }

  }

}
