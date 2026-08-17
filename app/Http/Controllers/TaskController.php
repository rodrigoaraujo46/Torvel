<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;

class TaskController extends Controller
{
    use AuthorizesRequests;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));

        $sort = $request->query('sort', 'newest');

        $status = in_array($request->query('status', 'all'), ['done', 'pending'], true)
            ? $request->query('status')
            : 'all';

        $user = $request->user();

        if (! $user) {
            $tasks = new Paginator([], 50);
            $counts = null;
        } else {
            $query = $user->tasks();

            if ($q !== '') {
                $query->where(function ($builder) use ($q) {
                    $builder->where('title', 'ilike', "%{$q}%")
                        ->orWhere('description', 'ilike', "%{$q}%");
                });
            }

            if ($status !== 'all') {
                $query->where('completed', $status === 'done');
            }

            $tasks = $query
                ->when($sort === 'due' || $sort === 'due_desc', function ($builder) use ($sort) {
                    $builder->orderByRaw('CASE WHEN due_date IS NULL THEN 1 ELSE 0 END')
                        ->orderBy('due_date', $sort === 'due_desc' ? 'desc' : 'asc');
                })
                ->when($sort === 'priority', function ($builder) {
                    $builder->orderByRaw("CASE priority WHEN 'high' THEN 0 WHEN 'medium' THEN 1 ELSE 2 END")
                        ->orderBy('created_at', 'desc');
                })
                ->when(in_array($sort, ['newest', 'oldest'], true), function ($builder) use ($sort) {
                    $builder->orderBy('created_at', $sort === 'oldest' ? 'asc' : 'desc');
                })
                ->simplePaginate(50);

            $counts = [
                'total' => $user->tasks()->count(),
                'done' => $user->tasks()->where('completed', true)->count(),
            ];
        }

        $filtersApplied = $q !== '' || $status !== 'all';

        return view('home', compact('tasks', 'sort', 'status', 'q', 'filtersApplied', 'counts'))
            ->fragmentIf($request->header('X-Load-More') === 'true', 'task-list');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('create', Task::class);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
            'priority' => 'required|in:low,medium,high',
        ]);

        auth()->user()->tasks()->create([
            ...$validated,
            'completed' => $request->boolean('completed'),
        ]);

        return redirect('/')->with('success', 'Your task has been posted!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task)
    {
        $this->authorize('update', $task);

        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, Task $task)
    {
        $this->authorize('update', $task);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
            'priority' => 'required|in:low,medium,high',
        ]);

        $task->update([
            ...$validated,
            'completed' => $request->boolean('completed'),
        ]);

        return redirect('/')->with('success', 'Task updated!');
    }

    public function toggle(Request $request, Task $task)
    {
        $this->authorize('update', $task);

        $task->update(['completed' => ! $task->completed]);

        if ($request->wantsJson()) {
            $counts = [
                'total' => $request->user()->tasks()->count(),
                'done' => $request->user()->tasks()->where('completed', true)->count(),
            ];

            return response()->json([
                'completed' => $task->completed,
                'counts' => $counts,
                'card' => view('components.task', ['task' => $task])->render(),
            ]);
        }

        return redirect()->back()->with('success', 'Task updated!');
    }

    public function destroy(Task $task)
    {
        $this->authorize('delete', $task);

        $task->delete();

        return redirect('/')->with('success', 'Task deleted!');
    }
}
