@extends('layouts.admin')

@section('title', 'Tambah Kategori')

@section('content')
<h1 class="h4 mb-4">Tambah Kategori</h1>
<div class="card"><div class="card-body">
   <form action="{{ route('admin.categories.store') }}" method="POST" novalidate>
      @csrf
      @include('admin.categories._form')
   </form>
</div></div>
@endsection
