<?php

namespace App\Http\Controllers;

use App\Models\activity;
use Illuminate\Http\Request;

class ActivitiesController extends Controller
{
  public function index()
  {
      return view('activity');
  }

  public function postreq(Request $req)
  {

      $ack= new activity;
      $title=$req->title;
      $ack->atitle=$req->title;
      $ack->asubject=$req->subject;
      $ack->alanguage=$req->lang;
      $ack->bactivity=$req->brief;
      $ext = $req->file('profile')->getClientOriginalExtension();
      $ack->uimage= $req->file('profile')->storeAs('profile', $title.'.'.$ext);
      $ack->save();
      $message='entered Successfully';

      return view('done');

      //return view('select');

      /*
      $tableis = new activity;

      $title title
      $subject subject
      $language lang
      $activity brief
      $image profile
      */
  }
}
