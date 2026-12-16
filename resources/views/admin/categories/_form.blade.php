<div class="form-group">
   <label for="name">Nama Kategori</label>
   <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $category->name ?? '') }}">
   @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="form-group">
   <label for="description">Deskripsi (opsional)</label>
   <textarea name="description" id="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description', $category->description ?? '') }}</textarea>
   @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<button type="submit" class="btn btn-primary">Simpan</button>
<a href="{{ route('admin.categories.index') }}" class="btn btn-link">Batal</a>
