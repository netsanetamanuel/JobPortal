<?php

namespace App\Http\Controllers;
use App\Mail\ResponseMail;
use App\Models\Application;
use Illuminate\Support\Facades\Mail;
class MailControler extends Controller{
    public function updateStatus($id,$status){

        $application = Application::findOrFail($id);

       $job = $application->job;

       $application->status= $status;
       $application->save(); // automaticaly saved status

        Mail::to('abrehotamanuell@gmail.com')->send(
             new ResponseMail($application)
             );

      return back()->with('success', 'Email sent!');
 
}
}






?>