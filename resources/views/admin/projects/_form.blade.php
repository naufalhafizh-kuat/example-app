<div class="mb-3">
    <label class="form-label">Title</label>
    <input type="text" name="title" value="{{ old('title', $project->title ?? '') }}"
           class="form-control @error('title') is-invalid @enderror">
    @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Description</label>
    <textarea name="description" rows="4"
              class="form-control @error('description') is-invalid @enderror">{{ old('description', $project->description ?? '') }}</textarea>
    @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Teknologi</label>
    <input type="text" name="teknologi" value="{{ old('teknologi', $project->teknologi ?? '') }}"
           class="form-control @error('teknologi') is-invalid @enderror" placeholder="Contoh: Laravel, Bootstrap, MySQL">
    @error('teknologi') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Image</label>
    <input type="text" name="image" value="{{ old('image', $project->image ?? '') }}"
           class="form-control @error('image') is-invalid @enderror" placeholder="Isi sama seperti data project yang sudah ada">
    @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Status</label>
    <input type="text" name="status" value="{{ old('status', $project->status ?? '') }}"
           class="form-control @error('status') is-invalid @enderror" placeholder="Isi sama seperti data project yang sudah ada">
    @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>