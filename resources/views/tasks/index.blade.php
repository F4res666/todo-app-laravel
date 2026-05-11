@extends('layouts.app')

@section('title', 'My Tasks')

@section('content')
<div class="page-header flex-between">
  <div>
    <h1>My Tasks</h1>
    <p>
      @if($filter === 'pending')   Showing pending tasks
      @elseif($filter === 'completed') Showing completed tasks
      @elseif($filter === 'overdue')  Showing overdue tasks
      @elseif($cat) Filtered by category
      @else All your tasks
      @endif
    </p>
  </div>
  <a href="{{ route('tasks.create') }}" class="btn btn-primary">
    <i class="bi bi-plus-lg"></i> New Task
  </a>
</div>

{{-- Stats --}}
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:1rem;margin-bottom:1.5rem">
  <a href="{{ route('tasks.index') }}" style="text-decoration:none">
    <div class="card p3" style="border-top:2px solid #6366f1;transition:border-color .15s">
      <div style="font-size:1.8rem;font-weight:700;color:#f1f5f9">{{ $stats['total'] }}</div>
      <div style="font-size:.75rem;text-transform:uppercase;letter-spacing:.7px;color:#94a3b8;margin-top:.25rem">Total</div>
    </div>
  </a>
  <a href="{{ route('tasks.index', ['filter' => 'pending']) }}" style="text-decoration:none">
    <div class="card p3" style="border-top:2px solid #f59e0b">
      <div style="font-size:1.8rem;font-weight:700;color:#f1f5f9">{{ $stats['pending'] }}</div>
      <div style="font-size:.75rem;text-transform:uppercase;letter-spacing:.7px;color:#94a3b8;margin-top:.25rem">Pending</div>
    </div>
  </a>
  <a href="{{ route('tasks.index', ['filter' => 'completed']) }}" style="text-decoration:none">
    <div class="card p3" style="border-top:2px solid #22c55e">
      <div style="font-size:1.8rem;font-weight:700;color:#f1f5f9">{{ $stats['completed'] }}</div>
      <div style="font-size:.75rem;text-transform:uppercase;letter-spacing:.7px;color:#94a3b8;margin-top:.25rem">Completed</div>
    </div>
  </a>
  <a href="{{ route('tasks.index', ['filter' => 'overdue']) }}" style="text-decoration:none">
    <div class="card p3" style="border-top:2px solid #ef4444">
      <div style="font-size:1.8rem;font-weight:700;color:#f1f5f9">{{ $stats['overdue'] }}</div>
      <div style="font-size:.75rem;text-transform:uppercase;letter-spacing:.7px;color:#94a3b8;margin-top:.25rem">Overdue</div>
    </div>
  </a>
</div>

{{-- Category filter pills --}}
@if($categories->count())
<div style="display:flex;gap:.5rem;flex-wrap:wrap;margin-bottom:1.25rem;align-items:center">
  <span style="font-size:.75rem;color:#94a3b8;font-weight:600">Categories:</span>
  <a href="{{ route('tasks.index', $filter !== 'all' ? ['filter' => $filter] : []) }}"
     class="badge {{ !$cat ? 'badge-blue' : 'badge-gray' }}" style="cursor:pointer;text-decoration:none">All</a>
  @foreach($categories as $category)
    <a href="{{ route('tasks.index', array_filter(['filter' => $filter !== 'all' ? $filter : null, 'category' => $category->id])) }}"
       class="badge {{ $cat == $category->id ? '' : 'badge-gray' }}"
       style="cursor:pointer;text-decoration:none;{{ $cat == $category->id ? 'background:'.$category->color.'22;color:'.$category->color : '' }}">
      <span style="width:7px;height:7px;border-radius:50%;background:{{ $category->color }};display:inline-block;margin-right:.3rem"></span>
      {{ $category->name }} ({{ $category->tasks_count }})
    </a>
  @endforeach
</div>
@endif

{{-- Task list --}}
@if($tasks->isEmpty())
  <div class="card p4" style="text-align:center;padding:3rem">
    <i class="bi bi-inbox" style="font-size:2.5rem;color:#475569;display:block;margin-bottom:1rem"></i>
    <p style="color:#94a3b8;margin-bottom:1.25rem">
      @if($filter === 'completed') No completed tasks yet.
      @elseif($filter === 'overdue') No overdue tasks. 
      @elseif($filter === 'pending') No pending tasks. 
      @else No tasks yet. Add your first one!
      @endif
    </p>
    <a href="{{ route('tasks.create') }}" class="btn btn-primary" style="display:inline-flex">
      <i class="bi bi-plus-lg"></i> Add Task
    </a>
  </div>
@else
  <div style="display:flex;flex-direction:column;gap:.75rem">
    @foreach($tasks as $task)
    <div class="card p3 fade-up" style="border-left:3px solid {{ $task->priorityColor() }};{{ $task->status === 'completed' ? 'opacity:.7' : '' }}">
      <div style="display:flex;align-items:flex-start;gap:1rem">

        {{-- Toggle checkbox --}}
        <form action="{{ route('tasks.toggle', $task) }}" method="POST" style="flex-shrink:0;margin-top:.1rem">
          @csrf @method('PATCH')
          <button type="submit" style="background:none;border:none;cursor:pointer;padding:0;display:flex">
            @if($task->status === 'completed')
              <i class="bi bi-check-circle-fill" style="font-size:1.25rem;color:#22c55e"></i>
            @else
              <i class="bi bi-circle" style="font-size:1.25rem;color:#475569"></i>
            @endif
          </button>
        </form>

        {{-- Task info --}}
        <div style="flex:1;min-width:0">
          <div style="display:flex;align-items:center;gap:.6rem;flex-wrap:wrap">
            <span style="font-weight:600;font-size:.95rem;{{ $task->status === 'completed' ? 'text-decoration:line-through;color:#475569' : '' }}">
              {{ $task->title }}
            </span>
            {{-- Priority badge --}}
            <span class="badge {{ $task->priority === 'high' ? 'badge-red' : ($task->priority === 'medium' ? 'badge-yellow' : 'badge-green') }}">
              {{ ucfirst($task->priority) }}
            </span>
            {{-- Status badge --}}
            <span class="badge {{ $task->status === 'completed' ? 'badge-green' : 'badge-gray' }}">
              {{ ucfirst($task->status) }}
            </span>
            {{-- Category badge --}}
            @if($task->category)
              <span class="badge" style="background:{{ $task->category->color }}22;color:{{ $task->category->color }}">
                {{ $task->category->name }}
              </span>
            @endif
            {{-- Overdue badge --}}
            @if($task->isOverdue())
              <span class="badge badge-red"><i class="bi bi-exclamation-triangle" style="margin-right:.2rem"></i>Overdue</span>
            @endif
          </div>

          @if($task->description)
            <p style="color:#94a3b8;font-size:.85rem;margin-top:.35rem">{{ Str::limit($task->description, 120) }}</p>
          @endif

          <div style="display:flex;gap:1rem;margin-top:.5rem;font-size:.78rem;color:#475569">
            @if($task->due_date)
              <span><i class="bi bi-calendar3"></i>
                Due {{ $task->due_date->format('M j, Y') }}
              </span>
            @endif
            <span><i class="bi bi-clock"></i> Created {{ $task->created_at->diffForHumans() }}</span>
          </div>
        </div>

        {{-- Actions --}}
        <div style="display:flex;gap:.4rem;flex-shrink:0">
          <a href="{{ route('tasks.edit', $task) }}" class="btn btn-ghost btn-sm">
            <i class="bi bi-pencil"></i>
          </a>
          <form action="{{ route('tasks.destroy', $task) }}" method="POST"
                onsubmit="return confirm('Delete task \'{{ addslashes($task->title) }}\'?')">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
          </form>
        </div>
      </div>
    </div>
    @endforeach
  </div>
@endif
@endsection
