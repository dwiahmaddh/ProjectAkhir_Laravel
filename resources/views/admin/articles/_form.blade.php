@php($isEdit = isset($article))

<div class="form-group">
   <label for="title">Judul</label>
   <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $article->title ?? '') }}">
   @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="form-row">
   <div class="form-group col-md-6">
      <label for="category_id">Kategori</label>
      <select name="category_id" id="category_id" class="form-control @error('category_id') is-invalid @enderror">
         <option value="">-- Pilih kategori --</option>
         @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected(old('category_id', $article->category_id ?? '') == $category->id)>{{ $category->name }}</option>
         @endforeach
      </select>
      @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
      @if ($categories->isEmpty())
         <small class="text-danger">Belum ada kategori. <a href="{{ route('admin.categories.create') }}">Buat kategori dulu</a>.</small>
      @endif
   </div>
   <div class="form-group col-md-6">
      <label for="status">Status</label>
      <select name="status" id="status" class="form-control @error('status') is-invalid @enderror">
         <option value="draft" @selected(old('status', $article->status ?? 'draft') === 'draft')>Draft</option>
         <option value="published" @selected(old('status', $article->status ?? 'draft') === 'published')>Published</option>
      </select>
      @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
   </div>
</div>

<div class="form-group">
   <label for="excerpt">Ringkasan (opsional, maks. 300 karakter)</label>
   <textarea name="excerpt" id="excerpt" rows="2" class="form-control @error('excerpt') is-invalid @enderror">{{ old('excerpt', $article->excerpt ?? '') }}</textarea>
   @error('excerpt') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="form-group">
   <label for="content">Isi Artikel</label>
   <textarea name="content" id="content" rows="12" class="form-control @error('content') is-invalid @enderror">{{ old('content', $article->content ?? '') }}</textarea>
   <small class="text-muted">Pisahkan paragraf dengan satu baris kosong.</small>
   @error('content') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
</div>

<div class="form-group">
   <label for="thumbnail">Gambar Utama (jpg, jpeg, png, webp; maks. 2 MB)</label>
   @if ($isEdit)
      <div class="mb-2"><img src="{{ $article->thumbnail_url }}" alt="" style="max-height:120px;border-radius:4px"></div>
   @endif
   <input type="file" name="thumbnail" id="thumbnail" class="form-control-file @error('thumbnail') is-invalid @enderror" accept=".jpg,.jpeg,.png,.webp">
   @error('thumbnail') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
   @if ($isEdit)
      <small class="text-muted">Biarkan kosong jika tidak ingin mengganti gambar.</small>
   @endif
</div>

<button type="submit" class="btn btn-primary">Simpan</button>
<a href="{{ route('admin.articles.index') }}" class="btn btn-link">Batal</a>
