<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    private function rules()
    {
        return [
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'teknologi'   => 'required|string|max:255',
            'image'       => 'required|string|max:255',
            'status'      => 'required|string|max:100',
        ];
    }

    public function index()
    {
        $projects = Project::orderBy('id', 'desc')->get();
        return view('admin.projects.index', compact('projects'));
    }

    public function exportPdf()
    {
        $projects = Project::orderBy('id', 'desc')->get();

        $pdf = Pdf::loadView('admin.projects.pdf', compact('projects'))
                  ->setPaper('a4', 'landscape');

        return $pdf->download('data-project.pdf');
    }

    public function create()
    {
        return view('admin.projects.create');
    }

    public function store(Request $request)
    {
        Project::create($request->validate($this->rules()));

        return redirect()->route('admin.projects.index')->with('success', 'Data project berhasil ditambahkan.');
    }

    public function edit(Project $project)
    {
        return view('admin.projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $project->update($request->validate($this->rules()));

        return redirect()->route('admin.projects.index')->with('success', 'Data project berhasil diubah.');
    }

    public function destroy(Project $project)
    {
        $project->delete();

        return redirect()->route('admin.projects.index')->with('success', 'Data project berhasil dihapus.');
    }
}