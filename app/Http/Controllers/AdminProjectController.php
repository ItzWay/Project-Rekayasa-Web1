<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Project;



class AdminProjectController extends Controller
{

    public function index()
    {
        $projects = Project::latest()->get();

        return view('admin.projects.index', compact('projects'));
    }

    public function create()
    {
        return view('admin.projects.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        File::ensureDirectoryExists(public_path('images'));

        $image = $request->file('image');
        $imageName = $image->hashName();

        $image->move(public_path('images'), $imageName);

        $project = new Project();
        $project->title = $request->title;
        $project->description = $request->description;
        $project->image = $imageName;
        $project->save();

        return redirect()
            ->route('admin.project.index')
            ->with('success', 'Data berhasil ditambahkan');
    }

    public function show(string $id)
    {
        $project = Project::findOrFail($id);

        return view('admin.projects.show', compact('project'));
    }

    public function edit(string $id)
    {
        $project = Project::findOrFail($id);

        return view('admin.projects.edit', compact('project'));
    }

    public function update(Request $request, string $id)
    {
        $project = Project::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $oldImage = $project->image;

        $project->title = $request->title;
        $project->description = $request->description;

        if ($request->hasFile('image')) {
            File::ensureDirectoryExists(public_path('images'));

            $image = $request->file('image');
            $imageName = $image->hashName();

            $image->move(public_path('images'), $imageName);

            $project->image = $imageName;
        }

        $project->save();

        if ($request->hasFile('image') && $oldImage) {
            File::delete(public_path('images/' . $oldImage));
        }

        return redirect()
            ->route('admin.project.index')
            ->with('success', 'Data berhasil diperbarui');
    }

    public function destroy(string $id)
    {
        $project = Project::findOrFail($id);
        $imageName = $project->image;

        $project->delete();

        if ($imageName) {
            File::delete(public_path('images/' . $imageName));
        }

        return redirect()
            ->route('admin.project.index')
            ->with('success', 'Data berhasil dihapus');
    }

    public function pdf()
    {
        $projects = Project::latest()->get();

        $pdf = pdf::loadView('admin.projects.pdf', compact('projects'))
            ->setPaper('a4', 'landscape');

        return $pdf->stream('laporan-projects.pdf');
    }

    public function exportPdf()
    {
        $projects = Project::all();

        $pdf = pdf::loadView('admin.projects.pdf', compact('projects'))
            ->setPaper('a4', 'landscape');

        return $pdf->stream('laporan-projects.pdf');
    }

    public function exportPdfById($id)
    {
        $project = Project::findOrFail($id);

        $pdf = Pdf::loadView('admin.projects.pdf_single', [
            'project' => $project
        ]);

        return $pdf->stream('project-' . $project->id . '.pdf');
    }
}
