<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function index(Request $request): View
    {
        $user   = auth()->user();
        $filter = $request->query('filter', 'all');
        $cat    = $request->query('category');

        $query = Task::where('user_id', $user->id)
                     ->with('category')
                     ->orderByRaw("CASE priority WHEN 'high' THEN 1 WHEN 'medium' THEN 2 ELSE 3 END")
                     ->orderBy('due_date');

        if ($filter === 'pending')   $query->pending();
        if ($filter === 'completed') $query->completed();
        if ($filter === 'overdue')   $query->overdue();
        if ($cat)                    $query->where('category_id', $cat);

        $tasks      = $query->get();
        $categories = $user->categories()->withCount('tasks')->get();

        $stats = [
            'total'     => Task::where('user_id', $user->id)->count(),
            'pending'   => Task::where('user_id', $user->id)->pending()->count(),
            'completed' => Task::where('user_id', $user->id)->completed()->count(),
            'overdue'   => Task::where('user_id', $user->id)->overdue()->count(),
        ];

        return view('tasks.index', compact('tasks', 'categories', 'stats', 'filter', 'cat'));
    }

    public function create(): View
    {
        $categories = auth()->user()->categories()->get();
        return view('tasks.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'due_date'    => 'nullable|date',
            'priority'    => 'required|in:low,medium,high',
            'category_id' => 'nullable|exists:categories,id',
        ]);

        // Make sure the category belongs to the user
        if (!empty($data['category_id'])) {
            $cat = auth()->user()->categories()->find($data['category_id']);
            if (!$cat) abort(403);
        }

        Task::create([
            ...$data,
            'user_id' => auth()->id(),
            'status'  => 'pending',
        ]);

        return redirect()->route('tasks.index')
                         ->with('success', 'Task "'.$data['title'].'" created!');
    }

    public function edit(Task $task): View
    {
        abort_if($task->user_id !== auth()->id(), 403);
        $categories = auth()->user()->categories()->get();
        return view('tasks.edit', compact('task', 'categories'));
    }

    public function update(Request $request, Task $task): RedirectResponse
    {
        abort_if($task->user_id !== auth()->id(), 403);

        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'due_date'    => 'nullable|date',
            'priority'    => 'required|in:low,medium,high',
            'category_id' => 'nullable|exists:categories,id',
            'status'      => 'required|in:pending,completed',
        ]);

        $task->update($data);

        return redirect()->route('tasks.index')
                         ->with('success', 'Task "'.$task->title.'" updated!');
    }

    public function destroy(Task $task): RedirectResponse
    {
        abort_if($task->user_id !== auth()->id(), 403);
        $title = $task->title;
        $task->delete();
        return redirect()->route('tasks.index')
                         ->with('success', 'Task "'.$title.'" deleted.');
    }

    public function toggle(Task $task): RedirectResponse
    {
        abort_if($task->user_id !== auth()->id(), 403);
        $task->update([
            'status' => $task->status === 'completed' ? 'pending' : 'completed',
        ]);
        return back()->with('success', 'Task status updated!');
    }
}