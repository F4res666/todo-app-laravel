@extends('layouts.app')

@section('title', 'Add Task')

@section('content')
<div class="page-header flex-between">
  <div>
    <h1>Add Task</h1>
    <p>Create a new task to stay on track</p>
  </div>
  <a href="{{ route('tasks.index') }}" class="btn btn-ghost"><i class="bi bi-arrow-left"></i> Back</a>
</div>

<div class="card p4" style="max-width:600px">
  @if($errors->any())
    <div class="errors">
      <ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
  @endif

  <form method="POST" action="{{ route('tasks.store') }}">
    @csrf

    <div class="form-group">
      <label class="lbl">Task Title *</label>
      <input type="text" name="title" class="input" value="{{ old('title') }}"
             placeholder="What needs to be done?" required autofocus>
    </div>

    <div class="form-group">
      <label class="lbl">Description</label>
      <textarea name="description" class="input" placeholder="Add details (optional)">{{ old('description') }}</textarea>
    </div>

    <div class="row2">
      <div class="form-group">
        <label class="lbl">Priority *</label>
        <select name="priority" class="input" required>
          <option value="low"    {{ old('priority') === 'low'    ? 'selected' : '' }}>🟢 Low</option>
          <option value="medium" {{ old('priority', 'medium') === 'medium' ? 'selected' : '' }}>🟡 Medium</option>
          <option value="high"   {{ old('priority') === 'high'   ? 'selected' : '' }}>🔴 High</option>
        </select>
      </div>
      <div class="form-group">
        <label class="lbl">Due Date</label>
        <input type="date" name="due_date" class="input" value="{{ old('due_date') }}">
      </div>
    </div>

    <div class="form-group">
      <label class="lbl">Category</label>
      <select name="category_id" class="input">
        <option value="">— No category —</option>
        @foreach($categories as $cat)
          <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
            {{ $cat->name }}
          </option>
        @endforeach
      </select>
      @if($categories->isEmpty())
        <p style="font-size:.78rem;color:#475569;margin-top:.35rem">
          No categories yet. <a href="{{ route('categories.index') }}">Create one</a>
        </p>
      @endif
    </div>

    <div style="display:flex;gap:.75rem;margin-top:.5rem">
      <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Save Task</button>
      <a href="{{ route('tasks.index') }}" class="btn btn-ghost">Cancel</a>
    </div>
  </form>
</div>
@endsection
