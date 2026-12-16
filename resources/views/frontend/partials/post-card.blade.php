<div class="col-lg-4 col-sm-6 mb-4">
   <article class="mb-5">
      <div class="post-slider slider-sm">
         <img loading="lazy" src="{{ $post->thumbnail_url }}" class="img-fluid" alt="{{ $post->title }}">
      </div>
      <h3 class="h5"><a class="post-title" href="{{ route('article.show', $post->slug) }}">{{ $post->title }}</a></h3>
      @include('frontend.partials.post-meta', ['post' => $post, 'class' => 'mb-2'])
      <p>{{ \Illuminate\Support\Str::limit($post->excerpt_text, 110) }}</p>
      <a href="{{ route('article.show', $post->slug) }}" class="btn btn-outline-primary">Baca Selengkapnya</a>
   </article>
</div>
