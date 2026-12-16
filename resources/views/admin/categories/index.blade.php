@extends('layouts.admin')

@section('title', 'Kategori')

@section('content')
<div class="d-flex align-items-center mb-4">
   <h1 class="h4 mb-0">Manajemen Kategori</h1>
   <a href="{{ route('admin.categories.create') }}" class="btn btn-primary ml-auto">+ Tambah Kategori</a>
</div>

<div class="card">
   <div class="table-responsive">
      <table class="table table-hover mb-0">
         <thead><tr><th>Nama</th><th>Slug</th><th>Deskripsi</th><th>Artikel</th><th class="text-right">Aksi</th></tr></thead>
         <tbody>
            @forelse ($categories as $category)
               <tr>
                  <td>{{ $category->name }}</td>
                  <td>{{ $category->slug }}</td>
                  <td>{{ $category->description }}</td>
                  <td>{{ $category->posts_count }}</td>
                  <td class="text-right text-nowrap">
                     <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                     <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kategori ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                     </form>
                  </td>
               </tr>
            @empty
               <tr><td colspan="5" class="text-center text-muted py-4">Belum ada kategori.</td></tr>
            @endforelse
         </tbody>
      </table>
   </div>
</div>
<div class="mt-3">{{ $categories->links() }}</div>
@endsection
