@if ($post->status === 'published')
   <span class="badge badge-success">Published</span>
@else
   <span class="badge badge-secondary">Draft</span>
@endif
