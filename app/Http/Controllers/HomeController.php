<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;


class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {

        $this->middleware(['auth','verified']);
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
     public function index()
     {
       $user = Auth::user();
       //dd($user);
         if(Auth::user()->is_admin)
         {
           return view('selectadmin');
         }

         return view('select');
     }

     public function adminHome()
   {
       return view('selectadmin');
   }
}
