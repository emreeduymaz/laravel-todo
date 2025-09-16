<?php

namespace App\Http\Controllers;


use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Project $project)
    {
        $userId = auth()->id();
        $isOwner = $project->user_id == $userId;
        $isCollaborator = $project->collaborators()->where('user_id', $userId)->exists();
        abort_unless($isOwner || $isCollaborator, 403);
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'nullable|string',
            'status' => 'required|in:todo,doing,done',
            'due_date' => 'nullable|date',
        ]);
        $project->tasks()->create($data);
        return back()->with('ok', 'Task created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project, Task $task)
    {
        $userId = auth()->id();
        $isOwner = $project->user_id == $userId;
        $isCollaborator = $project->collaborators()->where('user_id', $userId)->exists();
        abort_unless($isOwner || $isCollaborator, 403);
        abort_unless($task->project_id == $project->id, 404);
        return view('tasks.show', compact('task', 'project'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project $project, Task $task)
    {
        $userId = auth()->id();
        $isOwner = $project->user_id == $userId;
        $isCollaborator = $project->collaborators()->where('user_id', $userId)->exists();
        abort_unless($isOwner || $isCollaborator, 403);
        abort_unless($task->project_id == $project->id, 404);
        return view('tasks.edit', compact('task'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Project $project, Task $task)
    {
        $userId = auth()->id();
        $isOwner = $project->user_id == $userId;
        $isCollaborator = $project->collaborators()->where('user_id', $userId)->exists();
        abort_unless($isOwner || $isCollaborator, 403);
        abort_unless($task->project_id == $project->id, 404);
        if ($request->expectsJson()) {
            $data = $request->validate([
                'status' => 'required|in:todo,doing,done',
            ]);
            $task->update(['status' => $data['status']]);
            return response()->json(['ok' => true]);
        } else {
            $data = $request->validate([
                'title' => 'required|string|max:255',
                'body' => 'nullable|string',
                'status' => 'required|in:todo,doing,done',
                'due_date' => 'nullable|date',
            ]);
            $task->update($data);
            return redirect()->route('projects.show', $project)->with('ok', 'Task updated successfully');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project, Task $task)
    {
        $userId = auth()->id();
        $isOwner = $project->user_id == $userId;
        $isCollaborator = $project->collaborators()->where('user_id', $userId)->exists();
        abort_unless($isOwner || $isCollaborator, 403);
        abort_unless($task->project_id == $project->id, 404);
        $task->delete();
        return redirect()->route('projects.show', $project)->with('ok', 'Task deleted successfully');
    }

    // updateStatus removed; integrated into update()
}
