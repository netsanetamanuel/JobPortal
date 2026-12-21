<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Job;  

 

class JobController extends Controller
{
    // method shoing postjob view
    public function job($role_id){
            $job = Job::findOrFail($role_id);

    return view('employer.application', compact('job'));
    }

    public function managejobs(){
         $jobs = Job::get();
         return view('employer.jobs',compact('jobs'));
    }
    public function postjob(){
       
            return view('employer.create_job');
    }

    public function getjobs(){
        $jobs = Job::orderBy('created_at','DESC')
            ->paginate(10);
        

            return view('home',compact('jobs'));

    }
    // store job method in db
    public function store(Request $request)
    {
        $validated = $request->validate([
        // 'role_id'=>'required|numeric',
        'role_name' => 'required|string|max:255',
        'role_description' => 'required|string',
        'role_location' => 'required|string|max:255',
        'role_salary' => 'required|numeric|min:0',
        'role_type' => 'required|in:FULLTIME,PARTTIME,CONTRACT,INTERNSHIP',
        'role_company' => 'required|string|max:255',
       'role_settings' => 'required|in:remote,onsite,hybrid',
        'role_level' => 'required|in:JUNIOR,INTERMEDIATE,SENIOR',
        
             ]);

    Job::create($validated);

    return redirect('/postjob')
        ->with('success', 'Job posted successfully!');
}




}