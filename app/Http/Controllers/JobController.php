<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Job;

class JobController extends Controller
{
    // Show application view
    public function job($role_id)
    {
        $job = Job::findOrFail($role_id);

        return view('employer.application', compact('job'));
    }

    // Display all jobs for management
    public function managejobs()
    {
        $jobs = Job::get();

        return view('employer.jobs', compact('jobs'));
    }

    // Show job creation view
    public function postjob()
    {
        return view('employer.create_job');
    }

    // Display jobs on homepage
    
public function getjobs(Request $request)
{
    // Validate search and filter parameters
    $validated = $request->validate([
        'search' => 'nullable|string|max:100',

        'settings' => 'sometimes|array',
        'settings.*' => 'string|in:remote,hybrid,onsite',

        'types' => 'sometimes|array',
        'types.*' => 'string|in:FULLTIME,PARTTIME,CONTRACT,INTERNSHIP',
    ]);

    // Start the Eloquent query
    $query = Job::query();

    // SEARCH
    if (!empty($validated['search'])) {

        $search = mb_strtolower(trim($validated['search']));
        $keyword = "%{$search}%";

        $query->where(function ($q) use ($keyword) {

            $q->whereRaw('LOWER(role_name) LIKE ?', [$keyword])
              ->orWhereRaw('LOWER(role_company) LIKE ?', [$keyword])
              ->orWhereRaw('LOWER(role_description) LIKE ?', [$keyword])
              ->orWhereRaw('LOWER(role_location) LIKE ?', [$keyword]);

        });
    }

    // FILTER BY WORK SETTING
    if (!empty($validated['settings'])) {

        $query->whereIn('role_settings', $validated['settings']);

    }

    // FILTER BY EMPLOYMENT TYPE
    if (!empty($validated['types'])) {

        $query->whereIn('role_type', $validated['types']);

    }

    // GET FILTERED JOBS
    $jobs = $query
        ->orderBy('created_at', 'DESC')
        ->get();

    return view('home', compact('jobs'));
}


    // Store a new job
    public function store(Request $request)
    {
        $validated = $request->validate([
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

    // Display the edit form
    public function edit($id)
    {
        $job = Job::findOrFail($id);

        return view('employer.edit_job', compact('job'));
    }

    // Update an existing job using PATCH
    public function update(Request $request, $id)
    {
        $job = Job::findOrFail($id);

        $validated = $request->validate([
            'role_name' => 'sometimes|required|string|max:255',
            'role_description' => 'sometimes|required|string',
            'role_location' => 'sometimes|required|string|max:255',
            'role_salary' => 'sometimes|required|numeric|min:0',
            'role_type' => 'sometimes|required|in:FULLTIME,PARTTIME,CONTRACT,INTERNSHIP',
            'role_company' => 'sometimes|required|string|max:255',
            'role_settings' => 'sometimes|required|in:remote,onsite,hybrid',
            'role_level' => 'sometimes|required|in:JUNIOR,INTERMEDIATE,SENIOR',
        ]);

        $job->update($validated);

        return redirect('/managejobs')
            ->with('success', 'Job updated successfully!');
    }

    // Delete an existing job using DELETE
    public function destroy($id)
    {
        $job = Job::findOrFail($id);

        $job->delete();

        return redirect('/managejobs')
            ->with('success', 'Job deleted successfully!');
    }
}