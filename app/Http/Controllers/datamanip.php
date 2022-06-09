<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\academic_record;
use App\Models\acknowledgement;
use App\Models\bank_detail;
use App\Models\next_of_kin;
use App\Models\Personal_detail;
use App\Models\leftover;
use App\Models\addedimage;
use \PDF;
use Dompdf\Dompdf;


class datamanip extends Controller
{
    //
    public function index(Request $request)
    {
      $regno=$request->regno;


        $aca= new academic_record;
        $ack= new acknowledgement;
        $bak= new bank_detail;
        $nok= new next_of_kin;
        $pdt= new Personal_detail;
        $lft= new leftover;
        $img= new addedimage;

        $img->regno=$regno;
        $ext = $request->file('aadharimg')->getClientOriginalExtension();
        $img->aadharimg= $request->file('aadharimg')->storeAs('public/aadharimgs', $regno.'.'.$ext);

        $ext = $request->file('passbookimg')->getClientOriginalExtension();
        $img->passbookimg= $request->file('passbookimg')->storeAs('public/passbookimg', $regno.'.'.$ext);

        $ext = $request->file('10thmarksheet')->getClientOriginalExtension();
        $img->marksheet10= $request->file('10thmarksheet')->storeAs('public/10thmarksheet', $regno.'.'.$ext);

        $ext = $request->file('12thmarksheet')->getClientOriginalExtension();
        $img->marksheet12= $request->file('12thmarksheet')->storeAs('public/12thmarksheet', $regno.'.'.$ext);

        $ext = $request->file('communityimg')->getClientOriginalExtension();
        $img->communityimg= $request->file('communityimg')->storeAs('public/communityimg', $regno.'.'.$ext);




        $lft->regno=$regno;
        $lft->crimerecord=$request->crime;
        $lft->police=$request->police;
        $lft->railway=$request->railway;
        $lft->dismissed=$request->dismissed;
        $lft->enrollmentno=$request->enrollmentno;
        $lft->willing=$request->willness;
        $lft->nccunit=$request->NCCUnit;
        //echo dd($request->all());




        $aca->regno=$regno;
        $aca->Course=$request->ss_course;
        $aca->institution_name=$request->ss_insti;
        $aca->board_of_study	=$request->ss_board;
        $aca->year_of_passing	=$request->ss_pass;
        $aca->marks_or_cgpa	=$request->ss_cgpa;

        $ack->regno=$regno;
        $ack->place=$request->place;
        $ack->date=$request->date;
        $ext = $request->file('signature')->getClientOriginalExtension();
        $ack->signature= $request->file('signature')->storeAs('public/signatures', $regno.'.'.$ext);





        $bak->regno=$regno;
        $bak->IFSC_code=$request->IFSC_code;
        $bak->account_no=$request->Bank_Acct;
        $bak->aadhar_no=$request->Aadhar_No;
        $bak->PAN_no=$request->PAN_No;

        $nok->regno=$regno;
        $nok->relationship=$request->kin_Relationship;
        $nok->address=$request->kin_address;
        $nok->telephone_no=$request->kin_telephone;
        #dd($_FILES);
        #dd($request->file('signature'));
        $pdt->regno=$regno;
        $pdt->name=$request->name;
        $pdt->address=($request->address1).'<br>'.($request->address2).'<br>'.($request->address3);
        $pdt->contact_no=$request->contactNo;
        $pdt->email=$request->email;
        $pdt->dob=$request->dob;
        $pdt->age=$request->age;
        $pdt->gender=$request->gender;
        $pdt->fathersname=$request->fatherName;
        $pdt->mothersname=$request->motherName;
        $pdt->nationality=$request->nationality;
        $pdt->bloodgroup=$request->blood;
        $pdt->identification=$request->idmark_1.'<br>'.$request->idmark_2;
        $pdt->education=$request->qualification;
        $pdt->marks=$request->qualifications_per;
        $ext = $request->file('profile')->getClientOriginalExtension();
        $pdt->profilepic=$request->file('profile')->storeAs('public/profilepics', $regno.'.'.$ext);



/*
        $pdt->save();
        $nok->save();
        $ack->save();
        $aca->save();
        $bak->save();
        $lft->save();
        $img->save();
*/
        $mes='succesfully entered into database!';

        $decide=$request->action;
        //dd($request);
        if(!strcmp($decide,'printpdf'))
        {
          $aca=academic_record::where('regno', $regno)->first();
          $ack=acknowledgement::where('regno', $regno)->first();
          $ban=bank_detail::where('regno', $regno)->first();
          $nex=next_of_kin::where('regno', $regno)->first();
          $per=Personal_detail::where('regno', $regno)->first();
          $lef=leftover::where('regno', $regno)->first();
          $img=addedimage::where('regno',$regno)->first();

          $arr=['aca'=>$aca,'ack'=>$ack,'ban'=>$ban, 'nex'=>$nex,'per'=>$per,'lef'=>$lef,'img'=>$img];
          //set_time_limit(300);
          //PDF::setOptions(['dpi' => 72, 'defaultFont' => 'serif','fontHeightRatio' => 1.1 ]);
          $html= view('reg_form',$arr);
          //$pdf = PDF::loadView('reg_form',$arr)->setPaper('A4','portrait');
          //return $pdf->stream();

          $dompdf = new Dompdf(array('enable_remote' => true));
          $dompdf->loadHtml($html);
          // (Optional) Setup the paper size and orientation
          $dompdf->setPaper('A4', 'portrait');

          // Render the HTML as PDF
          $dompdf->render();
         return  $dompdf->stream("dompdf_out.pdf", array("Attachment" => false,"isRemoteEnabled" => true));

          // Output the generated PDF to Browser
          //return $dompdf->stream();
          /*
          $pdf = PDF::loadView('reg_form',$arr);
          return $pdf->stream('result.pdf', array('Attachment'=>0));

          Storage::put('public/pdf/'.$regno.'.pdf', $pdf->output());

          return $pdf->download($regno.'.pdf');*/
          //return view('reg_form',$arr);
        }

        return view('success',['message'=>$mes]);
       //to check all the datas dumped from the form
       //if your want to get single element,someName in this case
       //$someName = $request->someName;

    }
}
