<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;

class ProjectFileController extends Controller
{
    public function store(Request $request, Project $project)
    {
        $request->validate([
            'files.*' => 'required|file|mimes:jpg,jpeg,pdf|max:10240',
        ]);

        foreach ($request->file('files', []) as $file) {
            $path = $file->store('project-files/' . $project->id, 'public');

            $project->files()->create([
                'original_name' => $file->getClientOriginalName(),
                'file_path' => $path,
            ]);
        }

        return back()->with('success', 'Files uploaded successfully.');
    }

    //usuwanie 
    public function destroy($file)
    {
        $projectFile = \App\Models\ProjectFile::findOrFail($file);

        \Illuminate\Support\Facades\Storage::disk('public')->delete($projectFile->file_path);

        $projectFile->delete();

        return back()->with('success', 'File deleted successfully.');
    }

}