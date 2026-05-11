@extends('layouts.app')

@section('title', 'Edit Task')

@section('content')
<div class="page-header flex-between">
  <div>
    <h1>Edit Task</h1>
    <p>Update your task details</p>
  </div>
  <a href="{{ route('tasks.index') }}" class="btn btn-ghost"><i class="bi bi-arrow-left"></i> Back</a>
</div>

<div class="card p4" style="max-width:600px">
  @if($errors->any())
    <div class="errors">
      <ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
  @endif

  <form method="POST" action="{{ route('tasks.update', $task) }}">
    @csrf
    @method('PUT')

    <div class="form-group">
      <label class="lbl">Task Title *</label>
      <input type="text" name="title" class="input"
             value="{{ old('title', $task->title) }}" required autofocus>
    </div>

    <div class="form-group">
      <label class="lbl">Description</label>
      <textarea name="description" class="input">{{ old('description', $task->description) }}</textarea>
    </div>

    <div class="row3">
      <div class="form-group">
        <label class="lbl">Priority *</label>
        <select name="priority" class="input" required>
          <option value="low"    {{ old('priority', $task->priority) === 'low'    ? 'selected' : '' }}>🟢 Low</option>
          <option value="medium" {{ old('priority', $task->priority) === 'medium' ? 'selected' : '' }}>🟡 Medium</option>
          <option value="high"   {{ old('priority', $task->priority) === 'high'   ? 'selected' : '' }}>🔴 High</option>
        </select>
      </div>
      <div class="form-group">
        <label class="lbl">Status *</label>
        <select name="status" class="input" required>
          <option value="pending"   {{ old('status', $task->status) === 'pending'   ? 'selected' : '' }}>⏳ Pending</option>
          <option value="completed" {{ old('status', $task->status) === 'completed' ? 'selected' : '' }}>✅ Completed</option>
        </select>
      </div>
      <div class="form-group">
        <label class="lbl">Due Date</label>
        <input type="date" name="due_date" class="input"
               value="{{ old('due_date', $task->due_date?->format('Y-m-d')) }}">
      </div>
    </div>

    <div class="form-group">
      <label class="lbl">Category</label>
      <select name="category_id" class="input">
        <option value="">— No category —</option>
        @foreach($categories as $cat)
          <option value="{{ $cat->id }}" {{ old('category_id', $task->category_id) == $cat->id ? 'selected' : '' }}>
            {{ $cat->name }}
          </option>
        @endforeach
      </select>
    </div>

    <div style="display:flex;gap:.75rem;margin-top:.5rem">
      <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Update Task</button>
      <a href="{{ route('tasks.index') }}" class="btn btn-ghost">Cancel</a>
    </div>
  </form>

  <hr style="border-color:rgba(255,255,255,.06);margin:1.5rem 0">

  <form action="{{ route('tasks.destroy', $task) }}" method="POST"
        onsubmit="return confirm('Permanently delete this task?')">
    @csrf @method('DELETE')
    <button type="submit" class="btn btn-danger"><i class="bi bi-trash"></i> Delete This Task</button>
  </form>
</div>
@endsection
