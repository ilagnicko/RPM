<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // Gagamit tayo ng DB facade muna

class SubmissionController extends Controller
{
    public function index()
    {
        // Kukunin ang lahat ng data mula sa 'submissions' table
        $submissions = DB::table('submissions')->get();

        // Ipapasa ang data sa view
        return view('submissions', compact('submissions'));
    }
}