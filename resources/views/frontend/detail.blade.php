@extends('layouts.app')

@section('title', $post->title)
@section('description', $post->excerpt_text)

@section('content')
<section class="section">
   <div class="container">
      <article class="row mb-4">
         <div class="col-lg-10 mx-auto mb-4">
            @if ($post->status !== 'published')
               <div class="alert alert-warning">Pratinjau: artikel ini masih berstatus draft dan belum terlihat oleh pengunjung.</div>
            @endif
            <h1 class="h2 mb-3">{{ $post->title }}</h1>
            @include('frontend.partials.post-meta', ['post' => $post, 'class' => 'mb-3'])
         </div>
         <div class="col-12 mb-3">
            <div class="post-slider">
               <img src="{{ $post->thumbnail_url }}" class="img-fluid" alt="{{ $post->title }}">
            </div>
         </div>
         <div class="col-lg-10 mx-auto">
            <div class="content">
               @foreach ($post->paragraphs as $paragraph)
                  <p>{!! nl2br(e($paragraph)) !!}</p>
               @endforeach
            </div>
         </div>
      </article>

      <!-- komentar -->
      <div class="row" id="comments">
         <div class="col-lg-10 mx-auto">
            <hr>
            <h4 class="mb-4">Komentar ({{ $comments->count() }})</h4>

            @forelse ($comments as $comment)
               <div class="media mb-4">
                  <div class="media-body">
                     <h6 class="mb-0">{{ $comment->name }}</h6>
                     <small class="text-muted">{{ $comment->created_at->translatedFormat('d F Y, H:i') }}</small>
                     <p class="mt-2 mb-0">{!! nl2br(e($comment->content)) !!}</p>
                  </div>
               </div>
            @empty
               <p>Belum ada komentar. Jadilah yang pertama!</p>
            @endforelse

            @if ($post->status === 'published')
               <h5 class="mt-5 mb-3">Tulis Komentar</h5>
               <form method="POST" action="{{ route('comment.store', $post->slug) }}" novalidate>
                  @csrf
                  <div class="form-row">
                     <div class="form-group col-md-6">
                        <label for="c-name">Nama</label>
                        <input type="text" name="name" id="c-name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}">
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                     </div>
                     <div class="form-group col-md-6">
                        <label for="c-email">Email</label>
                        <input type="email" name="email" id="c-email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}">
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                     </div>
                  </div>
                  <div class="form-group">
                     <label for="c-content">Komentar</label>
                     <textarea name="content" id="c-content" rows="4" class="form-control @error('content') is-invalid @enderror">{{ old('content') }}</textarea>
                     @error('content') <div class="invalid-feedback">{{ $message }}</div> @enderror
                  </div>
                  <button type="submit" class="btn btn-primary">Kirim Komentar</button>
               </form>
            @endif
         </div>
      </div>
   </div>
</section>

@if ($related->isNotEmpty())
<section class="section-sm border-top">
   <div class="container">
      <div class="row">
         <div class="col-lg-12">
            <div class="title text-center">
               <h2 class="mb-5">Artikel Terkait</h2>
            </div>
         </div>
         @foreach ($related as $item)
            @include('frontend.partials.post-card', ['post' => $item])
         @endforeach
      </div>
   </div>
</section>
@endif
@endsection
