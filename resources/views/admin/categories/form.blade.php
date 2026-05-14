<div class="mb-3">
    <label class="form-label">Parent Category</label>
    <select name="parent_id" class="form-select">
        <option value="">None (Main Category)</option>
        @foreach($categories as $item)
            <option value="{{ $item->id }}"
                {{ old('parent_id', $category->parent_id ?? '') == $item->id ? 'selected' : '' }}>
                {{ $item->name }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label class="form-label">Name</label>
    <input type="text" name="name" class="form-control"
           value="{{ old('name', $category->name ?? '') }}" required>
</div>

<div class="mb-3">
    <label class="form-label">Image</label>
    <input type="file" name="image" class="form-control">
    @if(!empty($category->image))
        <div class="mt-2">
            <img src="{{ asset('storage/' . $category->image) }}" width="80">
        </div>
    @endif
</div>

<div class="mb-3">
    <label class="form-label">Status</label>
    <select name="status" class="form-select">
        <option value="1" {{ old('status', $category->status ?? 1) == 1 ? 'selected' : '' }}>Active</option>
        <option value="0" {{ old('status', $category->status ?? 1) == 0 ? 'selected' : '' }}>Passive</option>
    </select>
</div>
