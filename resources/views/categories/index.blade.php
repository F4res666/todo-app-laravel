@extends('layouts.app')

@section('title', 'Categories')

@section('content')
<div class="page-header">
  <h1>Categories</h1>
  <p>Organise your tasks into categories</p>
</div>

<div style="display:grid;grid-template-columns:320px 1fr;gap:1.5rem;align-items:start">

  {{-- Add category form --}}
  <div class="card p4">
    <h3 style="font-size:1rem;font-weight:600;margin-bottom:1.25rem">
      <i class="bi bi-plus-circle" style="color:#818cf8;margin-right:.4rem"></i>New Category
    </h3>

    @if($errors->any())
      <div class="errors">
        <ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
      </div>
    @endif

    <form method="POST" action="{{ route('categories.store') }}">
      @csrf
      <div class="form-group">
        <label class="lbl">Category Name *</label>
        <input type="text" name="name" class="input" value="{{ old('name') }}"
               placeholder="e.g. Work, Health, Shopping" required>
      </div>
      <div class="form-group">
        <label class="lbl">Colour *</label>
        <div style="display:flex;gap:.6rem;flex-wrap:wrap;margin-bottom:.5rem" id="color-picker">
          @foreach(['#6366f1','#22c55e','#f59e0b','#ef4444','#06b6d4','#a855f7','#f97316','#ec4899','#14b8a6'] as $clr)
            <label style="cursor:pointer">
              <input type="radio" name="color" value="{{ $clr }}"
                     {{ old('color', '#6366f1') === $clr ? 'checked' : '' }}
                     style="display:none" class="color-radio">
              <span style="display:block;width:28px;height:28px;border-radius:50%;background:{{ $clr }};border:2px solid {{ old('color','#6366f1') === $clr ? '#fff' : 'transparent' }};transition:border .15s"
                    onclick="this.previousElementSibling.checked=true;document.querySelectorAll('.color-dot').forEach(d=>d.style.borderColor='transparent');this.style.borderColor='#fff'" class="color-dot">
              </span>
            </label>
          @endforeach
        </div>
      </div>
      <button type="submit" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Add Category</button>
    </form>
  </div>

  {{-- Category list --}}
  <div>
    @if($categories->isEmpty())
      <div class="card p4" style="text-align:center;padding:2.5rem">
        <i class="bi bi-tags" style="font-size:2.5rem;color:#475569;display:block;margin-bottom:1rem"></i>
        <p style="color:#94a3b8">No categories yet. Create your first one!</p>
      </div>
    @else
      <div style="display:flex;flex-direction:column;gap:.75rem">
        @foreach($categories as $category)
        <div class="card p3" style="border-left:3px solid {{ $category->color }}">
          <div style="display:flex;align-items:center;gap:.75rem">
            <div style="width:36px;height:36px;border-radius:8px;background:{{ $category->color }}22;display:flex;align-items:center;justify-content:center;flex-shrink:0">
              <i class="bi bi-tag" style="color:{{ $category->color }}"></i>
            </div>
            <div style="flex:1">
              <div style="font-weight:600">{{ $category->name }}</div>
              <div style="font-size:.78rem;color:#94a3b8">{{ $category->tasks_count }} task{{ $category->tasks_count !== 1 ? 's' : '' }}</div>
            </div>
            <div style="display:flex;gap:.4rem">
              <button onclick="openEdit({{ $category->id }}, '{{ addslashes($category->name) }}', '{{ $category->color }}')"
                      class="btn btn-ghost btn-sm"><i class="bi bi-pencil"></i></button>
              <form action="{{ route('categories.destroy', $category) }}" method="POST"
                    onsubmit="return confirm('Delete category \'{{ addslashes($category->name) }}\'? Tasks will keep their content but lose this category.')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
              </form>
            </div>
          </div>
        </div>
        @endforeach
      </div>
    @endif
  </div>
</div>

{{-- Edit modal --}}
<div id="edit-modal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.6);z-index:999;align-items:center;justify-content:center">
  <div class="card p4" style="width:100%;max-width:380px;position:relative">
    <h3 style="font-size:1rem;font-weight:600;margin-bottom:1.25rem">Edit Category</h3>
    <form method="POST" id="edit-form" action="">
      @csrf @method('PUT')
      <div class="form-group">
        <label class="lbl">Name *</label>
        <input type="text" name="name" id="edit-name" class="input" required>
      </div>
      <div class="form-group">
        <label class="lbl">Colour *</label>
        <div style="display:flex;gap:.6rem;flex-wrap:wrap">
          @foreach(['#6366f1','#22c55e','#f59e0b','#ef4444','#06b6d4','#a855f7','#f97316','#ec4899','#14b8a6'] as $clr)
            <label style="cursor:pointer">
              <input type="radio" name="color" value="{{ $clr }}" style="display:none" class="edit-color-radio">
              <span style="display:block;width:28px;height:28px;border-radius:50%;background:{{ $clr }};border:2px solid transparent;transition:border .15s" class="edit-color-dot"></span>
            </label>
          @endforeach
        </div>
      </div>
      <div style="display:flex;gap:.75rem">
        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Save</button>
        <button type="button" onclick="closeEdit()" class="btn btn-ghost">Cancel</button>
      </div>
    </form>
  </div>
</div>

<script>
function openEdit(id, name, color) {
  document.getElementById('edit-form').action = '/categories/' + id;
  document.getElementById('edit-name').value = name;
  document.querySelectorAll('.edit-color-radio').forEach(r => {
    r.checked = r.value === color;
    const dot = r.nextElementSibling;
    dot.style.borderColor = r.value === color ? '#fff' : 'transparent';
    r.addEventListener('change', () => {
      document.querySelectorAll('.edit-color-dot').forEach(d => d.style.borderColor = 'transparent');
      dot.style.borderColor = '#fff';
    });
  });
  const modal = document.getElementById('edit-modal');
  modal.style.display = 'flex';
}
function closeEdit() {
  document.getElementById('edit-modal').style.display = 'none';
}
document.getElementById('edit-modal').addEventListener('click', function(e) {
  if (e.target === this) closeEdit();
});
</script>
@endsection
