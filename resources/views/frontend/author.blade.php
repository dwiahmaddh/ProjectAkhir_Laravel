@extends('layouts.app')

@section('title', $author->name)

@section('content')
<section class="section-sm border-bottom">
   <div class="container">
      <div class="row">
         <div class="col-12">
            <div class="title-bordered mb-5 d-flex align-items-center">
               <h1 class="h4">{{ $author->name }}</h1>
               <ul class="list-inline social-icons ml-auto mr-3 d-none d-sm-block">
                  <li class="list-inline-item"><a href="#"><i class="ti-facebook"></i></a></li>
                  <li class="list-inline-item"><a href="#"><i class="ti-twitter-alt"></i></a></li>
                  <li class="list-inline-item"><a href="#"><i class="ti-github"></i></a></li>
               </ul>
            </div>
         </div>
         <div class="col-lg-3 col-md-4 mb-4 mb-md-0 text-center text-md-left">
            <img loading="lazy" class="rounded-lg img-fluid" src="{{ $author->photo_url }}" alt="{{ $author->name }}">
         </div>
         <div class="col-lg-9 col-md-8 content text-center text-md-left">
            @if ($author->bio)
               <p>{{ $author->bio }}</p>
            @else
               <p>Penulis ini belum menambahkan profil.</p>
            @endif
         </div>
      </div>
   </div>
</section>

<section class="section-sm">
   <div class="container">
      <div class="row">
         <div class="col-lg-12">
            <div class="title text-center">
               <h2 class="mb-5">Artikel oleh {{ $author->name }}</h2>
            </div>
         </div>
         @forelse ($posts as $post)
            @include('frontend.partials.post-card', ['post' => $post->setRelation('user', $author)])
         @empty
            <div class="col-12 text-center"><p>Penulis ini belum memiliki artikel yang dipublikasikan.</p></div>
         @endforelse
      </div>
      <div class="row">
         <div class="col-12">{{ $posts->links() }}</div>
      </div>
   </div>
</section>
@endsection
