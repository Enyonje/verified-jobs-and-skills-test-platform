<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Job;

class HomeController extends Controller
{
    public function index()
    {
        $featuredJobs = Job::latest()->take(5)->get();
        return view('index', compact('featuredJobs'));
    }
}