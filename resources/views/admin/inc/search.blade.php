@extends('admin/inc/master')
@section('content')

<div class="container">

    <h2 class="mb-4">Search Results for: <span class="text-primary">{{ $query }}</span></h2>
    <hr>

    {{-- ✅ PRODUCTS --}}
    @if(count($products) > 0)
        <h3>Products</h3>
        <div class="mb-4">
            @foreach($products as $p)
                <div class="card mb-2 p-3">
                    <h4>{{ $p->name }}</h4>
                    <p><strong>Price:</strong> {{ $p->price }}</p>
                    <p><strong>Description:</strong> {{ $p->description }}</p>

                    @if(isset($p->image))
                        <img src="{{ url('public/admin/product/'.$p->image) }}" width="120">
                    @endif
                </div>
            @endforeach
        </div>
    @else
        <h4 class="text-danger">No products found!</h4>
    @endif

    <hr>

    {{-- ✅ POSTS --}}
    @if(count($posts) > 0)
        <h3>Posts</h3>
        <div class="mb-4">
            @foreach($posts as $post)
                <div class="card mb-2 p-3">
                    <h4>{{ $post->title }}</h4>
                    <p>{{ $post->description }}</p>

                    @if(isset($post->image))
                        <img src="{{ url('public/admin/post/'.$post->image) }}" width="120">
                    @endif
                </div>
            @endforeach
        </div>
    @else
        <h4 class="text-danger">No posts found!</h4>
    @endif

    <hr>

    {{-- ✅ BLOGS --}}
    @if(count($abouts) > 0)
        <h3>Blogs</h3>
        <div class="mb-4">
            @foreach($abouts as $blog)
                <div class="card mb-2 p-3">
                    <h4>{{ $blog->title }}</h4>
                    <p>{{ $blog->description }}</p>
                </div>
            @endforeach
        </div>
    @else
        <h4 class="text-danger">No blogs found!</h4>
    @endif

    <hr>

    {{-- ✅ USERS --}}
    @if(count($comments) > 0)
        <h3>Users</h3>
        <div class="mb-4">
            @foreach($comments as $u)
                <div class="card mb-2 p-3">
                    <h4>{{ $u->name }}</h4>
                    <p><strong>Email:</strong> {{ $u->email }}</p>
                    <p><strong>password:</strong> {{ $u->password }}</p>
                </div>
            @endforeach
        </div>
    @else
        <h4 class="text-danger">No users found!</h4>
    @endif

</div>

@endsection
