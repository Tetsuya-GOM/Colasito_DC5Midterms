<?php

namespace App\Http\Controllers;

use App\Models\JobPosting;
use Inertia\Inertia;
use Illuminate\Http\Request;

class JobPostingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Fetch all jobs to display on the dashboard
        return Inertia::render('Dashboard', [
            'jobs' => JobPosting::latest()->get() // Added latest() so new jobs appear at the top
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // This tells Laravel to load the Create.vue file in resources/js/Pages/Jobs/
        return Inertia::render('Jobs/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'job_title' => 'required',
            'company' => 'required',
            'description' => 'required',
            'location' => 'required',
        ]);

        JobPosting::create($request->all());

        // Redirecting to dashboard and using 'message' to match the Dashboard.vue flash check
        return redirect()->route('dashboard')->with('message', 'Job created successfully!');
    }

    // ... other methods (show, edit, update, destroy) can stay empty for now
}
