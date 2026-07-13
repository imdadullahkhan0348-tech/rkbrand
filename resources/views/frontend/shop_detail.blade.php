@extends('frontend/master')
@section('index')
 @if(Session::has('size'))
   <div class="alert alert-primary text-dark">{{Session()->get('size')}}</div>
  @endif
      <section >

     <div class="container-fluid">
            <!-- main navbar area -->
            <!-- end of navbar area -->
               <div class="row">
            <div class="col-sm-12 m ">
                <h2 class="text-center mt-1">Shop Detail</h2>
            </div>
               </div>
             <div class="row">
        <div class="col-sm-12 about">
            <h5 class="text-center text-light ">
              <span><a class="text-warning" href="">Home</a></span><span> /shop_detail</span>
            </h5>
        </div>
             </div>         
   </div>

    <div class="container mt-4">
     <div class="row  ">
      <div class="col-lg-5 col-md-6 col-sm-12">
        <form action="{{url('fronted/addtocart')}}" method="post" enctype="multipart/form-data">
          @csrf
          <input type="hidden" value="{{$products->id}}" name="product_id">
          <input type="hidden" value="{{$user->id}}" name="user_id">
          <div id="demo" class="carousel slide" data-ride="carousel">
          <ul class="carousel-indicators">
            @foreach($images as $key=>$image)
            <li data-target="#demo" data-slide-to="{{$key}}" class="{{ $key = 0 ?  'active' : ''}}"></li>
            @endforeach
          </ul>
        <div class="carousel-inner">
        
          @foreach($images as $key=> $image)
    <div class="carousel-item {{$key == 0 ? 'active' : '' }}">
      <img src="{{url('public/admin/product/multy_image/' .$image->image)}}" class="img-fluid"
       alt="First slide" width="500" height="200">
       
    </div>
    @endforeach
   
    
  </div>
  <a class="carousel-control-prev" href="#demo" data-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </a>
  <a class="carousel-control-next" href="#demo" data-slide="next">
    <span class="carousel-control-next-icon"></span>
  </a>
</div>
</div>
        <div class="col-lg-7 col-md-7 col-sm-12 border  align-items-center">
            <h6><span><b>name:</b></span>: <span>{{$products->name}}</span></h6>
            <p><span><b>price:</b></span>: <span> ${{$products->price}}.00</span></p>
            <p><span><b>disc:</b></span>: <span>${{$products->discount}}.00</span></p>
            <p><span><b>netprice:</b></span>: <span>${{$products->price - $products->discount}}.00</span></p>
            <p>
              {{$products->description}}
            </p>
            <div class="select-opt  d-flex justify-content-around mb-1">
                <select name="size" min="1" max="122" class="form-control col-sm-6" id="">
                    <option value="">--size--</option>
                    <option value="S">S</option>
                    <option value="m">M</option>
                    <option value="l">L</option>
                    <option value="xl">XL</option>
                </select>
                
                <input type="number" min="1" class="form-control col-sm-5" name="qty">
            </div>
        </div>
      </div>
        <div class="row">
            <div class="col-lg-5 col-md-5 col-sm-12 offset-1">
                    <a href="" class="btn btn-info"> Buy new</a>
                    <button type="submit" class="btn btn-info"> add to cart</button>
            </div>
        </div>
        </form>
        <div class="row mt-2">
            <div class="col-lg-4 col-md-4 col-sm-12 offset-1">
                    
                    <a href="" class="btn btn-info"><i class="fa fa-heart"></i> add to wishlist</a>

            </div>
            <div class="col-lg-6 col-md-6 col-sm-12 offset-1">
                    
                    <a href="" class="btn btn-info"><i class="fa fa-facebook"></i> </a>
                    <a href="" class="btn btn-info"><i class="fa fa-twitter"></i> </a>
                    <a href="" class="btn btn-info"><i class="fa fa-youtube"></i> </a>
                    <a href="" class="btn btn-info"><i class="fa fa-phone"></i> </a>

            </div>
        </div>
   </div>
    </section>
@endsection
    
