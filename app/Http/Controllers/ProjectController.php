<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = \App\Models\Project::all();
        return view('admin.projects', compact('projects'));
    }

    public function store(Request $request)
    {
        Project::create([
            'title' => $request->title,
            'description' => $request->description,
            'github' => $request->github,
            'website' => $request->website,
        ]);

        return redirect('/admin/projects');
    }

    public function destroy(Project $project)
    {
        $project->delete();
        return redirect('/admin/projects');
    }

    public function edit(Project $project)
    {
        return view('admin.edit-project', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $project->update([
            'title' => $request->title,
            'description' => $request->description,
            'github' => $request->github,
        ]);
        return redirect('/admin/projects');
    }
}