<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
class ProjectApiController extends Controller
{
    // Menampilkan semua project
    public function index()
    {
        $projects = Project::all();

        return response()->json([
            'success' => true,
            'message' => 'Data project berhasil ditampilkan',
            'data' => $projects
        ], 200);
    }

    // Menampilkan detail project
    public function show(string $id)
    {
        $project = Project::findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'Detail project berhasil ditampilkan',
            'data' => $project
        ], 200);
    }

    // Menambahkan project
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'teknologi' => 'required|string|max:255',
            'image' => 'nullable|string|max:255',
            'status' => 'required|string|max:255',
        ]);

        $project = Project::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Project berhasil ditambahkan',
            'data' => $project
        ], 201);
    }

    // Memperbarui project
    public function update(Request $request, string $id)
    {
        $project = Project::findOrFail($id);

        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|required|string',
            'teknologi' => 'sometimes|required|string|max:255',
            'image' => 'sometimes|nullable|string|max:255',
            'status' => 'sometimes|required|string|max:255',
        ]);

        $project->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Project berhasil diperbarui',
            'data' => $project
        ], 200);
    }

    // Menghapus project
    public function destroy(string $id)
    {
        $project = Project::findOrFail($id);

        $project->delete();

        return response()->json([
            'success' => true,
            'message' => 'Project berhasil dihapus'
        ], 200);
    }
}
