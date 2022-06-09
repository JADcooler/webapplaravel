<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\campdetail;
use Illuminate\Support\Facades\Auth;

class FilldetailsController extends Controller
{
    //
    public function index()
    {
        return view('filldetailsview');
    }

    public function filldetails(Request $request)
    {
        $cmp= new campdetail;

        $cmp->regno=$request->regno;
        $cmp->regimentalno=$request->regimentalno;
        $cmp->name=$request->name;
        $cmp->address=$request->address;
        $cmp->gender=$request->gender;
        $cmp->year=$request->year;
        $cmp->rank=$request->rank;
        $cmp->department=$request->department;
        $cmp->fathersname=$request->fathersname;
        $cmp->dateofenrollment=$request->dateofenrollment;
        $cmp->dateofbirth=$request->dateofbirth;
        $cmp->mobileno=$request->mobileno;
        $cmp->insti=$request->insti;

        $user = Auth::user();

        $user->regno=$request->regno;
        $user->save();
        $cmp->save();

        return view('success',['message'=>'Data saved successfully' ]);

    }
}
