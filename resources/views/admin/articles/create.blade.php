@extends('layouts.admin')

@section('title', 'Tambah Artikel')

@section('content')
<h1 class="h4 mb-4">Tambah Artikel</h1>
<div class="card"><div class="card-body">
   <form action="{{ route('admin.articles.store') }}" method="POST" enctype="multipart/form-data" novalidate>
      @csrf
      @include('admin.articles._form')
   </form>
</div></div>
@endsection
