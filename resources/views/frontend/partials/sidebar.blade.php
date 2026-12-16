<!-- Search -->
<div class="widget">
   <h5 class="widget-title"><span>Cari</span></h5>
   <form action="{{ route('home') }}" method="GET" class="widget-search">
      <input id="sidebar-search" name="s" type="search" placeholder="Ketik &amp; tekan Enter..." value="{{ request('s') }}">
      <button type="submit"><i class="ti-search"></i></button>
   </form>
</div>

<!-- categories -->
<div class="widget">
   <h5 class="widget-title"><span>Kategori</span></h5>
   <ul class="list-unstyled widget-list">
      @forelse ($sidebarCategories as $cat)
         <li>
            <a href="{{ route('home', ['category' => $cat->slug]) }}" class="d-flex">{{ $cat->name }}
               <small class="ml-auto">({{ $cat->posts_count }})</small></a>
         </li>
      @empty
         <li><small>Belum ada kategori.</small></li>
      @endforelse
   </ul>
</div>

<!-- popular post -->
<div class="widget">
   <h5 class="widget-title"><span>Artikel Populer</span></h5>
   @forelse ($sidebarPopular as $item)
      <ul class="list-unstyled widget-list">
         <li class="media widget-post align-items-center">
            <a href="{{ route('article.show', $item->slug) }}">
               <img loading="lazy" class="mr-3" src="{{ $item->thumbnail_url }}" alt="{{ $item->title }}">
            </a>
            <div class="media-body">
               <h5 class="h6 mb-0"><a href="{{ route('article.show', $item->slug) }}">{{ $item->title }}</a></h5>
               <small>{{ number_format($item->views) }}x dibaca</small>
            </div>
         </li>
      </ul>
   @empty
      <small>Belum ada artikel.</small>
   @endforelse
</div>

<!-- latest post -->
<div class="widget">
   <h5 class="widget-title"><span>Artikel Terbaru</span></h5>
   @forelse ($sidebarLatest as $item)
      <ul class="list-unstyled widget-list">
         <li class="media widget-post align-items-center">
            <a href="{{ route('article.show', $item->slug) }}">
               <img loading="lazy" class="mr-3" src="{{ $item->thumbnail_url }}" alt="{{ $item->title }}">
            </a>
            <div class="media-body">
               <h5 class="h6 mb-0"><a href="{{ route('article.show', $item->slug) }}">{{ $item->title }}</a></h5>
               <small>{{ $item->published_at?->translatedFormat('d F Y') }}</small>
            </div>
         </li>
      </ul>
   @empty
      <small>Belum ada artikel.</small>
   @endforelse
</div>
