<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        // $jobs = Job::with('employer')->latest()->simplePaginate(3);

        return view('tasks.tasks');
    }
}
