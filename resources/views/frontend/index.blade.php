@extends('frontend/master')
@section('index')

@if(Session::has('message'))
<div class="alert alert-success">{{Session()->get('message')}}</div>
@endif
@if(Session::has('login'))
<div class="alert alert-primary">{{Session()->get('login')}}</div>
@endif
@if(Session::has('check'))
<div class="alert">{{Session()->get('check')}}</div>
@endif
@if(Session::has('user'))
<div class="alert alert-info">{{Session()->get('user')}}</div>
@endif


      <!-- main navbar area -->
  
    <!-- end of navbar area -->
    <section >
              <!-- this is for banner -->
              <div class="container-fluid">
                <div class="row">
                <div class="col-sm-12">
  <div id="demo" class="carousel slide" data-ride="carousel">
    
    <!-- Indicators -->
    <ul class="carousel-indicators">
      @foreach($banners as $key => $banner)
        <li data-target="#demo" data-slide-to="{{ $key }}" class="{{ $key == 0 ? 'active' : '' }}"></li>
      @endforeach
    </ul>

    <!-- Slideshow -->
    <div class="carousel-inner">
      @foreach($banners as $key => $banner)
        <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
          <img src="{{ asset('public/admin/banner/' . $banner->image) }}" class="banner"
           alt="{{$banner->image}}" style="height: 400px;">
          
          <div class="carousel-caption">
            <h2 class="text-light banner-head">{{ $banner->title }}</h2>
            <p class="text-light banner-par">{{ $banner->description }}</p>
            <a href="#" class="btn btn-info banner-btn">Shop Here</a>
          </div>
        </div>
      @endforeach
    </div>

    <!-- Controls -->
    <a class="carousel-control-prev" href="#demo" data-slide="prev">
      <span class="carousel-control-prev-icon"></span>
    </a>
    <a class="carousel-control-next" href="#demo" data-slide="next">
      <span class="carousel-control-next-icon"></span>
    </a>

  </div>
</div>

                </div>
                <!-- this is  banner is end -->
                 <!-- categrories area -->
                  <div class="categories-shop">

                    <div class="row mt-3">
                      @foreach($categories as $category)
                      <div class="col-sm-12 col-lg-4 col-md-6">
                        <div class="shop-cat-box">
                            <img src="{{url('public/admin/category/', $category->image)}}" width="240"
                             class="image" alt="{{$category->name}}">
                            <a href="{{ url('fronted/category/'.$category->id) }}" class="btn hvr-hover">{{$category->name}}</a>
                        </div>
                      </div>
                      @endforeach
                      
                    </div>
                 </div>
                 <!-- end of categories area -->
                  <!-- products area -->
                  <div class="products">
                    <h2 class="text-center bg-info">Products</h2>
                    <p>ut ipsa laboriosam sint tenetur excepturi error? Suscipit
                       ad nisi ex explicabo cumque consequatur inventore voluptate laudantium!</p>
                    <div class="row">
                      @foreach($products as $product)
                    
                      <div class="col-sm-12 col-lg-4 col-md-6">
                        <div class="card">
                          <div class="card-body">
                            <div class="btn-list">
                              <a class="btn btn-info " href="{{url('fronted/shop_detail',$product->id)}}"><i class="fa fa-eye"></i></a>
                              <a class="btn btn-info" href="{{url('fronted/add_to_wish',$product->id)}}"><i class="fa fa-heart"></i></a>
                              <a class="btn btn-info" href="{{url('fronted/comment',$product->id)}}"><i class="fa fa-comment"></i></a>
                            </div>
                            <img src="{{url('public/admin/product/',$product->image)}}" alt="" class="img-fluid">
                            <a href="{{url('fronted/shop_detail',$product->id)}}" class="btn btn-hvr-cart"> add to cart</a>
                          </div>
                        </div>
                           <p class="m-0 ml-3">
                             <span> {{$product->name}}</span>
                            </p > 
                             <p class="m-0 ml-3">
                           <p class="m-0 ml-3">
                             <span>color: {{$product->color}}</span>
                            </p > 
                             <p class="m-0 ml-3">

                         <span> $ {{$product->price}}.00</span>
                        </p > 
                       <p class="m-0 ml-3">
                         <span><b>disc</b> : </span><span> $ {{$product->discount}}.00</span>
                       </p>
                      </div>
                      @endforeach
                    </div>
                  </div>
                </div>
                <!-- products area -->
                 <!-- post area begin -->
 
 <div class="container-fluid"> 
  <div class="posts">
     <h2 class="text-center bg-info">latest posts</h2>
      <p class="text-center">it is the latest posts which is used in this website;</p>
       <div class="row">
         <div class="col-sm-12"> 
          <div class="row">
             @foreach( $posts as $post)
             <div class="col-sm-12 col-md-6 col-lg-6 col-12">
               <h3 class="text-danger">{{$post->title}}</h3>
               
               
               <p class="post-p"> {{$post->description}} </p>
                <div class="btn-list"> 
                  <a class="btn btn-info " href="views"><i class="fa fa-eye"></i>
                  <a class="btn btn-info" href="{{ url('fronted/like', $post->id) }}">
                    <i class="fa fa-heart"></i>
  
</a>
                  
                     </a>
                      <a class="btn btn-info" href="{{url('fronted/post_comment',$post->id)}}">
                        <i class="fa fa-comment"></i></a>
                     </div>
                     </div>
                      <div class="col-sm-12 col-md-6 col-lg-6 col-12"> 
                        <img src="{{url('public/admin/post/',$post->image)}}" class="img-fluid" alt="">
                       </div> 
                      </div> @endforeach
                     </div> 
                    </div> 
                  </div>
                  </div>
                  

              <!-- end post area -->
              
            
    </section>
@endsection
            
