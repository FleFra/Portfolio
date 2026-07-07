<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use Illuminate\Http\Request;

class SkillController extends Controller
{
    public function index()
    {
        $skills = Skill::all();

        return view('admin.skills', compact('skills'));
    }

    public function store(Request $request)
    {
        Skill::create([
            'name' => $request->name,
            'level' => $request->level,
        ]);

        return redirect('/admin/skills');
    }

    public function edit(Skill $skill)
    {
        return view('admin.edit-skill', compact('skill'));
    }

    public function update(Request $request, Skill $skill)
    {
        $skill->update([
            'name' => $request->name,
            'level' => $request->level,
        ]);
        return redirect('/admin/skills');
    }

    public function destroy(Skill $skill)
    {
        $skill->delete();
        return redirect('/admin/skills');
    }
}