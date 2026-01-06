<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $project=Project::latest()->get();
        return view('admin.project.index', compact('project'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.project.add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
            // dd(request()->all());
          $validatedData = $request->validate([
            'image_project' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'nama_project' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'tipe_project' => 'required|string|max:255',
            'link_project' => 'nullable|url',
            'view' => 'nullable|integer',
            'tech' => 'required|array',
        ]);

        // Handle file upload
        if ($request->hasFile('image_project')) {
            $imagePath = $request->file('image_project')->store('project_images', 'public');
            $validatedData['image_project'] = $imagePath;
        }

        // Convert fitur array to JSON
        $validatedData['tech'] = json_encode($validatedData['tech']);

        $validatedData['view'] = 0;

        Project::create($validatedData);

        return redirect()->route('adminProject')->with('success', 'Project berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $project = Project::findOrFail($id);
        return view('user.detail-Project', compact('project'));
    }
    public function katalogProject()
    {
        $projects = Project::all();
        return view('user.projects', compact('projects'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $project = Project::findOrFail($id);
        return view('admin.project.edit', compact('project'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $project = Project::findOrFail($id);

        $validatedData = $request->validate([
            'image_project' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'nama_project' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'tipe_project' => 'required|string|max:255',
            'link_project' => 'nullable|url',
            'view' => 'nullable|integer',
            'tech' => 'required|array',
        ]);

        // Handle file upload
        if ($request->hasFile('image_project')) {
            // Delete old image if exists
            if ($project->image_project && Storage::disk('public')->exists($project->image_project)) {
                Storage::disk('public')->delete($project->image_project);
            }

            $imagePath = $request->file('image_project')->store('project_images', 'public');
            $validatedData['image_project'] = $imagePath;
        }

        // Convert fitur array to JSON
        $validatedData['tech'] = json_encode($validatedData['tech']);

        $project->update($validatedData);

        return redirect()->route('adminProject')->with('success', 'Project berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
     {
        $project= Project::findOrFail($id);

         if ($project->image_project && Storage::disk('public')->exists($project->image_project)) {
        Storage::disk('public')->delete($project->image_project);
    }

        $project->delete();
        return redirect()->route('adminProject')
            ->with('success', 'project berhasil dihapus!');
    }
}
