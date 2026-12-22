<?php

namespace App\Http\Controllers;
use App\Models\Job;
use App\Models\Application;  
use Illuminate\Http\Request;

class ApplicationController extends Controller{


    public function show_apps(){
        $applications =Application::with('job')
        ->orderBy('user_name','DESC')
        ->paginate(20);

        return view('employer.applicants',compact('applications'));
    }
    public function postapplication($role_id){
        $job = Job::findOr($role_id);

        return view ('employer.application',compact('job'));
    }



    public function store(Request $request){
  


          $validated= $request -> validate([
              'user_name' => 'required|string|max:255',
            'user_email' => 'required|email|max:255',
            'letter_txt' => 'required|string',
            'role_id' => 'required|exists:jobs,id',
            'resume_file' => 'required|file|mimes:pdf|max:5120'
           ]);


           $resume_path = $request->file('resume_file')
                                    ->store('resumes','public');

            Application::create([
            'user_name' => $validated['user_name'],
            'user_email' => $validated['user_email'],
            'letter_txt' => $validated['letter_txt'],
            'role_id' => $validated['role_id'],
            'resume_file' => $resume_path,
        ]);

        return back()->with('msg', 'Application submitted successfully!');


        

       


    }
}

 ?>