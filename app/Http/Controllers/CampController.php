<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Dompdf\Dompdf;
use App\Models\campdetail;
use Illuminate\Support\Facades\DB;

class CampController extends Controller
{
    public function camper()
    {
      $alldetails=campdetail::all();
      return view('campselect',['records'=>$alldetails]);
    }

    public function camperquery(Request $request)
    {

      $cmpyear='<>';
      $cmpsdsw='<>';
      $cmpinsti='<>';

      $cmpyear1='-1';
      $cmpsdsw1='-1';
      $cmpinsti1='-1';

      if($request->year!='ALL')
      {
          $cmpyear='=';
          $cmpyear1=$request->year;
      }
      if($request->sdsw!='ALL')
      {
          $cmpsdsw = '=';
          $cmpsdsw1 = $request->sdsw;
      }
      if($request->insti!='ALL')
      {
          $cmpinsti='=';
          $cmpinsti1=$request->insti;
      }

      $users = DB::table('campdetails')
                ->where('year', $cmpyear, $cmpyear1)
                ->where('gender', $cmpsdsw, $cmpsdsw1)
                ->where('insti',$cmpinsti,$cmpinsti1)
                ->get();

            //dd($users);
              return view('campselect',['records'=>$users]);

/*
      if($request->year=='ALL' and $request->sdsw=='ALL')
      {
        $alldetails=campdetail::all();
        dd($alldetails);
        return view('campselect',['records'=>$alldetails]);
      }

      else if($request->year=='ALL')
      {
        if($request->sdsw=='SD')$query='MALE';
        else $query='FEMALE';
        $details=campdetail::where('gender',$query)->get();
        return view('campselect',['records'=>$details]);
      }

      else
      {
        $details=campdetail::where('year',$request->year)->get();
        return view('campselect',['records'=>$details]);
      }*/
    }

    public function campgenerator(Request $request)
    {


      $okay=$request->input('selections');
      $sd=array();
      $sw=array();
      foreach($okay as $ok)
      {
        $stuff=campdetail::find($ok);
        if($stuff->gender=='MALE')
          array_push($sd,$stuff);
        else array_push($sw,$stuff);
      }






      $from = date('d-m-Y', strtotime($request->from));
      $to = date('d-m-Y', strtotime($request->to));


      if($request->buttontype=='detailed')
      {
          return view('detailedcamp',['sd'=>$sd,'sw'=>$sw,'from'=>$from,'to'=>$to]);
      }
      else
      {
        // code...
        return view('campformgenerator',['sd'=>$sd,'sw'=>$sw]);
      }
    }



  public function index()
  {
    $html= view('campdoc');
    //$pdf = PDF::loadView('reg_form',$arr)->setPaper('A4','portrait');
    //return $pdf->stream();

    $dompdf = new Dompdf();
    $dompdf->loadHtml($html);
    // (Optional) Setup the paper size and orientation
    $dompdf->setPaper('A4', 'portrait');

    // Render the HTML as PDF
    $dompdf->render();
   return  $dompdf->stream("dompdf_out.pdf", array("Attachment" => false));

  }


}
