@extends('layouts.admin')

@section('title', 'Artikel')

@section('content')
<div class="d-flex align-items-center mb-4">
   <h1 class="h4 mb-0">Manajemen Artikel</h1>
   <a href="{{ route('admin.articles.create') }}" class="btn btn-primary ml-auto">+ Tambah Artikel</a>
</div>

<div class="card">
   <div class="table-responsive">
      <table class="table table-hover mb-0">
         <thead>
            <tr><th>Gambar</th><th>Judul</th><th>Kategori</th><th>Penulis</th><th>Status</th><th>Dibaca</th><th class="text-right">Aksi</th></tr>
         </thead>
         <tbody>
            @forelse ($articles as $article)
               <tr>
                  <td><img src="{{ $article->thumbnail_url }}" class="table-thumb" alt=""></td>
                  <td>{{ $article->title }}</td>
                  <td>{{ $article->category->name }}</td>
                  <td>{{ $article->user->name }}</td>
                  <td>@include('admin.articles._status', ['post' => $article])</td>
                  <td>{{ number_format($article->views) }}</td>
                  <td class="text-right text-nowrap">
                     <a href="{{ route('article.show', $article->slug) }}" target="_blank" class="btn btn-sm btn-outline-secondary">Lihat</a>
                     <a href="{{ route('admin.articles.edit', $article->id) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                     <form action="{{ route('admin.articles.destroy', $article->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus artikel ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                     </form>
                  </td>
               </tr>
            @empty
               <tr><td colspan="7" class="text-center text-muted py-4">Belum ada artikel.</td></tr>
            @endforelse
         </tbody>
      </table>
   </div>
</div>
<div class="mt-3">{{ $articles->links() }}</div>
@endsection
