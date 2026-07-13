    <section >

<div class="container">
  <div class="posts">
    <h2 class="text-center bg-info">Latest Posts</h2>
    <p class="text-center">These are the latest posts used on this website.</p>

    <div class="row">
      @foreach($posts as $post)
        <div class="col-md-6 mb-4">
          <div class="card p-3 shadow-sm">
            <h3 class="text-danger">{{ $post->title }}</h3>
            <p>{{ $post->description }}</p>

            <div class="d-flex align-items-center gap-2">
              {{-- Like Button --}}
              <a class="btn btn-info" href="{{ url('fronted/like', $post->id) }}">
                @if($post->is_liked)
                  <i class="fa fa-heart text-danger"></i>
                @else
                  <i class="fa fa-heart-o"></i>
                @endif
                {{ $post->like_count }}
              </a>

              {{-- Comment Button --}}
              <a class="btn btn-secondary" href="{{ url('fronted/post_comment', $post->id) }}">
                <i class="fa fa-comment"></i>
              </a>

              {{-- View Button --}}
              <a class="btn btn-info" href="#">
                <i class="fa fa-eye"></i>
              </a>
            </div>

            <div class="mt-3">
              <img src="{{ url('public/admin/post/' . $post->image) }}" 
                   class="img-fluid rounded" alt="Post Image">
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</div>
 </section>

