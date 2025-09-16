<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $userId = auth()->id();
        $projects = Project::where('user_id', $userId)
            ->orWhereHas('collaborators', function($q) use ($userId) {
                $q->where('users.id', $userId);
            })
            ->latest()
            ->distinct()
            ->paginate(10);
        return view('projects.index', compact('projects'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('projects.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);
        $project = auth()->user()->projects()->create($data + [
            'slug' => $this->makeUniqueSlug($data['name'])
        ]);
        return redirect()->route('projects.show', $project)->with('ok', 'Project created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project)
    {
        $userId = auth()->id();
        $isOwner = $project->user_id == $userId;
        $isCollaborator = $project->collaborators()->where('user_id', $userId)->exists();
        abort_unless($isOwner || $isCollaborator, 403);
        $project->load(['tasks', 'collaborators']);
        return view('projects.show', compact('project'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project $project)
    {
        if ($project->user_id != auth()->id()) {
            return redirect()->route('projects.show', $project)->with('warn', 'Bu işlemi yapmak için yetkiniz yok.');
        }
        return view('projects.edit', compact('project'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Project $project)
    {
        if ($project->user_id != auth()->id()) {
            return redirect()->route('projects.show', $project)->with('warn', 'Bu işlemi yapmak için yetkiniz yok.');
        }
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);
        $updates = $data;
        if ($project->name !== $data['name']) {
            $updates['slug'] = $this->makeUniqueSlug($data['name']);
        }
        $project->update($updates);
        return redirect()->route('projects.show', $project)->with('ok', 'Project updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project)
    {
        if ($project->user_id != auth()->id()) {
            return redirect()->route('projects.show', $project)->with('warn', 'Bu işlemi yapmak için yetkiniz yok.');
        }
        $project->delete();
        return redirect()->route('projects.index')->with('ok', 'Project deleted successfully');
    }

    public function addCollaborator(Request $request, Project $project)
    {
        abort_unless($project->user_id == auth()->id(), 403);
        $data = $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);
        $user = User::where('email', $data['email'])->first();
        if ($user->id === $project->user_id) {
            return back()->withErrors(['email' => 'Proje sahibi zaten sizsiniz.']);
        }
        $project->collaborators()->syncWithoutDetaching([$user->id]);
        return back()->with('ok', 'Kullanıcı işbirlikçi olarak eklendi');
    }

    public function removeCollaborator(Project $project, User $user)
    {
        abort_unless($project->user_id == auth()->id(), 403);
        $project->collaborators()->detach($user->id);
        return back()->with('ok', 'Kullanıcı işbirlikçiden çıkarıldı');
    }

    private function makeUniqueSlug(string $name): string
    {
        $base = \Illuminate\Support\Str::slug($name) ?: 'project';
        $slug = $base;
        $i = 1;
        while (Project::where('slug', $slug)->exists()) {
            $slug = $base.'-'.(++$i);
        }
        return $slug;
    }
}
