<ul class="list-inline post-meta {{ $class ?? 'mb-3' }}">
   <li class="list-inline-item"><i class="ti-user mr-2"></i>
      <a href="{{ route('author', $post->user_id) }}">{{ $post->user->name }}</a>
   </li>
   <li class="list-inline-item">Tanggal : {{ $post->published_at?->translatedFormat('d F Y') ?? '-' }}</li>
   <li class="list-inline-item">Kategori :
      <a href="{{ route('home', ['category' => $post->category->slug]) }}" class="ml-1">{{ $post->category->name }}</a>
   </li>
</ul>
