<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class TaskController extends Controller
{
    public function index(Project $project)
    {

        return $project->tasks()->get([
            "task_desc",
            "status",
            "createdate"
        ]);
    }

    public function create(Project $project)
    {
        $task = new Task;

        return view('tasks.task_form', compact('task', 'project'));
    }

    /*public function show(Task $task)
    {
        return Task::where('id', $id)->firstOrFail();
    }*/

    public function store(Request $request, Project $project)
    {
        $deets = $request->validate([

            'task_desc' => 'required|string',
            'status' => 'required|in:Pending,In Progress,Complete',
        ]);

        try {

            $project->tasks()->create([
                'project_id' => $project->project_id,
                'task_desc' =>  $deets['task_desc'],
                'status' =>  $deets['status'],
            ]);

            return response()->json([
                'status' => "success",
                'message' => "Task created successfully"
            ]);
        } catch (Exception $e) {
            Log::error('Task setup failed', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'status' => 'error',
                'message' => 'Task setup failed'
            ]);
        }
    }

    public function edit(Task $task)
    {
        return view('tasks.task_form', compact('task'));
    }

    public function update(Request $request, Task $task)
    {

        try {
            $deets = $request->validate([
                'task_desc' => 'required|string',
                'status' => 'required|in:Pending,In Progress,Complete',
            ]);

            $task->update($deets);

            return response()->json([
                'status' => "success",
                'message' => "Task updated successfully"
            ]);
        } catch (Exception $e) {
            Log::error('Task update failed', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }
    }

    public function destroy(Task $task)
    {
        try {
            $task->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Task deleted successfully!'
            ]);
        } catch (Exception $e) {
            Log::error('Task deletion failed', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'status' => 'error',
                'message' => 'Task deletion failed'
            ]);
        }
    }
}
