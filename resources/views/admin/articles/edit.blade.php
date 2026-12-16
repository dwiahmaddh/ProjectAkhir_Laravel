@extends('layouts.admin')

@section('title', 'Edit Artikel')

@section('content')
<h1 class="h4 mb-4">Edit Artikel</h1>
<div class="card"><div class="card-body">
   <form action="{{ route('admin.articles.update', $article->id) }}" method="POST" enctype="multipart/form-data" novalidate>
      @csrf
      @method('PUT')
      @include('admin.articles._form')
   </form>
</div></div>
@endsection
