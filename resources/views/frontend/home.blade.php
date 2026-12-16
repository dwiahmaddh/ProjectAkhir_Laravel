@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<section class="section">
   <div class="container">
      <div class="row">
         <div class="col-lg-8 mb-5 mb-lg-0">
            @if ($keyword !== '' || $categorySlug)
               <div class="title-bordered mb-5 d-flex align-items-center">
                  <h1 class="h4">
                     @if ($keyword !== '') Hasil pencarian: "{{ $keyword }}" @else Kategori: {{ $categorySlug }} @endif
                  </h1>
                  <a href="{{ route('home') }}" class="ml-auto small">Hapus filter</a>
               </div>
            @endif

            @forelse ($posts as $post)
               @include('frontend.partials.post-item', ['post' => $post])
            @empty
               <p>Belum ada artikel yang ditemukan.</p>
            @endforelse

            {{ $posts->links() }}
         </div>

         <aside class="col-lg-4 sidebar">
            @include('frontend.partials.sidebar')
         </aside>
      </div>
   </div>
</section>
@endsection
