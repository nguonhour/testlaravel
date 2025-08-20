<?php

namespace App\Http\Controllers;
use App\Models\Job;
use Illuminate\Http\Request;

class JobController extends Controller
{
    public function index() 
    {
        $jobs = Job::with('employer')->latest()->paginate(3);
        return view('pages.service',['jobs'=>$jobs]
    );
    }
    public function create() 
    {
        return view('pages.create');
    }
    public function show(Job $job) 
    {
        return view('pages.job', ['job' => $job]);

    }
    public function store() 
    {
        request()->validate([
            'title' => 'required|min:3|max:50',//['required', 'min:3']
            'salary' => 'required|numeric|min:1000|max:100000',
        ]);
        // dd("kakakak");
        Job::create([
            'title' => request('title'),
            'salary' => request('salary'),
            'employer_id' => 1, // assuming you have an employer with ID 1
        ]);
        return redirect('pages/service');
    }
    public function edit(Job $job) 
    {
        return view('pages.edit', ['job' => $job]);
    }
    public function update(Request $request, Job $job) 
    {
         $request->validate([
            'title' => 'required|min:3|max:50',
            'salary' => 'required|numeric|min:1000|max:100000',
        ]);

        $job->update([
            'title' => $request->input('title'),
            'salary' => $request->input('salary'),
        ]);
        return redirect("/pages/service/{$job->id}");
    }
    public function delete(Job $job)
    {
        $job->delete();
        return redirect('/pages/service');
    }
}
