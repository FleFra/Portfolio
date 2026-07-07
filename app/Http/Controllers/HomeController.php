<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Skill;

class HomeController extends Controller
{
    public function index()
    {
        $projects = Project::all();
        $skills = Skill::all();

        return view('home', compact('projects', 'skills'));
    }
}