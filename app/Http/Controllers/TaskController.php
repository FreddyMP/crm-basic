<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    private function companyId(): int
    {
        return auth()->user()->company_id;
    }

    public function index(Request $request)
    {
        $query = Task::where('company_id', $this->companyId())
            ->with('lead', 'assignedTo', 'createdBy');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        } else {
            // By default, show pending and in progress
            $query->whereIn('status', ['pending', 'in_progress']);
        }

        if ($request->filled('assigned_to')) {
            $query->where('assigned_to', $request->assigned_to);
        } elseif (!auth()->user()->isAdmin()) {
            // Non-admins can only see their own tasks
            $query->where('assigned_to', auth()->id());
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        $tasks = $query->orderBy('due_date')->paginate(15)->withQueryString();
        
        $users = User::where('company_id', $this->companyId())->get();
        $priorities = Task::$priorities;
        $statuses = Task::$statuses;

        return view('tasks.index', compact('tasks', 'users', 'priorities', 'statuses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'lead_id'     => 'nullable|exists:leads,id',
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority'    => 'required|in:' . implode(',', array_keys(Task::$priorities)),
            'type'        => 'required|string',
            'due_date'    => 'nullable|date',
            'assigned_to' => 'nullable|exists:users,id',
        ]);

        Task::create(array_merge($request->except('_token'), [
            'company_id' => $this->companyId(),
            'created_by' => auth()->id(),
            'assigned_to'=> $request->assigned_to ?? auth()->id(),
            'status'     => 'pending',
        ]));

        return back()->with('success', 'Tarea creada exitosamente.');
    }

    public function show(Task $task)
    {
        abort_if($task->company_id !== $this->companyId(), 403);
        $task->load('lead', 'assignedTo', 'createdBy');
        return response()->json($task);
    }

    public function update(Request $request, Task $task)
    {
        abort_if($task->company_id !== $this->companyId(), 403);
        
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority'    => 'required|in:' . implode(',', array_keys(Task::$priorities)),
            'status'      => 'required|in:' . implode(',', array_keys(Task::$statuses)),
            'type'        => 'required|string',
            'due_date'    => 'nullable|date',
            'assigned_to' => 'nullable|exists:users,id',
        ]);

        $oldStatus = $task->status;
        $task->update($request->except(['_token', '_method']));

        // If status changed to completed, call complete method to log activity
        if ($oldStatus !== 'completed' && $request->status === 'completed') {
            $task->complete();
        }

        return back()->with('success', 'Tarea actualizada.');
    }

    public function destroy(Task $task)
    {
        abort_if($task->company_id !== $this->companyId(), 403);
        $task->delete();
        return back()->with('success', 'Tarea eliminada.');
    }

    public function markAsCompleted(Task $task)
    {
        abort_if($task->company_id !== $this->companyId(), 403);
        $task->complete();
        return back()->with('success', 'Tarea marcada como completada.');
    }
}
