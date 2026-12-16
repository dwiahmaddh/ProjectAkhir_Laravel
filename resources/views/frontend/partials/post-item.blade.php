<article class="row mb-5">
   <div class="col-12">
      <div class="post-slider">
         <img loading="lazy" src="{{ $post->thumbnail_url }}" class="img-fluid" alt="{{ $post->title }}">
      </div>
   </div>
   <div class="col-12 mx-auto">
      <h3><a class="post-title" href="{{ route('article.show', $post->slug) }}">{{ $post->title }}</a></h3>
      @include('frontend.partials.post-meta', ['post' => $post, 'class' => 'mb-4'])
      <p>{{ $post->excerpt_text }}</p>
      <a href="{{ route('article.show', $post->slug) }}" class="btn btn-outline-primary">Baca Selengkapnya</a>
   </div>
</article>
