<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Dompdf\Dompdf;
use App\Models\campdetail;
class CampController extends Controller
{
    public function camper()
    {
      $alldetails=campdetail::all();
      return view('campselect',['records'=>$alldetails]);
    }

    public function camperquery(Request $request)
    {

      if($request->year=='ALL' and $request->sdsw=='ALL')
      {
        $alldetails=campdetail::all();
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
      }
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

      if($request->buttontype=='detailed')
      {

          return view('detailedcamp',['sd'=>$sd,'sw'=>$sw]);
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
