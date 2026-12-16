@extends('layouts.admin')

@section('title', 'Edit Kategori')

@section('content')
<h1 class="h4 mb-4">Edit Kategori</h1>
<div class="card"><div class="card-body">
   <form action="{{ route('admin.categories.update', $category->id) }}" method="POST" novalidate>
      @csrf
      @method('PUT')
      @include('admin.categories._form')
   </form>
</div></div>
@endsection
