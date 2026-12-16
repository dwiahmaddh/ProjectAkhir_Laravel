@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<h1 class="h4 mb-4">Dashboard</h1>

<div class="row">
   <div class="col-sm-6 col-lg-3 mb-4">
      <div class="card stat-card"><div class="card-body">
         <div class="text-muted">Total Artikel</div>
         <div class="num">{{ $totalPosts }}</div>
         <small class="text-muted">{{ $publishedPosts }} published</small>
      </div></div>
   </div>
   <div class="col-sm-6 col-lg-3 mb-4">
      <div class="card stat-card"><div class="card-body">
         <div class="text-muted">Kategori</div>
         <div class="num">{{ $totalCategories }}</div>
      </div></div>
   </div>
   <div class="col-sm-6 col-lg-3 mb-4">
      <div class="card stat-card"><div class="card-body">
         <div class="text-muted">Komentar</div>
         <div class="num">{{ $totalComments }}</div>
      </div></div>
   </div>
   <div class="col-sm-6 col-lg-3 mb-4">
      <div class="card stat-card"><div class="card-body">
         <div class="text-muted">Pesan Masuk</div>
         <div class="num">{{ $totalMessages }}</div>
      </div></div>
   </div>
</div>

<div class="card">
   <div class="card-header bg-white d-flex align-items-center">
      <strong>Artikel Terbaru</strong>
      <a href="{{ route('admin.articles.create') }}" class="btn btn-sm btn-primary ml-auto">+ Tambah Artikel</a>
   </div>
   <div class="table-responsive">
      <table class="table mb-0">
         <thead><tr><th>Judul</th><th>Kategori</th><th>Penulis</th><th>Status</th></tr></thead>
         <tbody>
            @forelse ($latestPosts as $post)
               <tr>
                  <td><a href="{{ route('admin.articles.edit', $post->id) }}">{{ $post->title }}</a></td>
                  <td>{{ $post->category->name }}</td>
                  <td>{{ $post->user->name }}</td>
                  <td>@include('admin.articles._status', ['post' => $post])</td>
               </tr>
            @empty
               <tr><td colspan="4" class="text-center text-muted">Belum ada artikel.</td></tr>
            @endforelse
         </tbody>
      </table>
   </div>
</div>
@endsection
