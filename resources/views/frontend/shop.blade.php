@extends('frontend/master')
@section('index')
    <section >

     <div class="container-fluid">
         
      </div>
     <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12 m ">
                <h2 class="text-center mt-1">Shop</h2>
            </div>
        </div>
        <div class="row">
        <div class="col-sm-12 about">
            <h5 class="text-center text-light ">
              <span><a class="text-warning" href="">Home</a></span><span> /Shop</span>
            </h5>
        </div>
        </div>
        <div class="row m-1">
          <div class="col-sm-4 col-md-6 col-lg-6">
            <h4 class=" text-center">Categories</h4>
            <hr class="bg-info">
            <table class="table table-bordered table-dark">
              <tr>
                <td><a href="" class="btn btn-info col-sm-12 dropdown-toggle" data-toggle="dropdown">
                  man 
                  </a>
                <ul class="dropdown-menu border col-sm-4">
                    <a class="dropdown-item border" href="#">cotton</a>
                    <a class="dropdown-item border" href="#">Dilpasand</a>
                    <a class="dropdown-item border" href="#">lata</a>
                </ul>
                </td>
                   <td>
                    <a href="" class="btn btn-info  col-sm-12 dropdown-toggle" data-toggle="dropdown">
                       woman 
                    </a>
                <ul class="dropdown-menu border col-sm-4">
                    <a class="dropdown-item border" href="#">w-sotton</a>
                    <a class="dropdown-item border" href="#">loan</a>
                    <a class="dropdown-item border" href="#">summer</a>
                </ul>
                </td>
                 <td><a href="" class="btn btn-info  col-sm-12 dropdown-toggle" data-toggle="dropdown">
                  babies 
                  </a>
                <ul class="dropdown-menu border  col-sm-4">
                    <a class="dropdown-item border" href="#">shirt</a>
                    <a class="dropdown-item border" href="#">janes</a>
                </ul>
                </td>
              
              </tr>
            </table>
           </div>
           <div class="col-sm-4 col-md-6 col-lg-3">
            <h4 class="text-center">size</h4>
            <hr class="bg-info">
            <select name="" class="dropdown form-control" max="34" min="0" id="">
              <option value="">--size--</option>
              <option value="s">S</option>
              <option value="m">M</option>
              <option value="l">L</option>
              <option value="xl">XL</option>
            </select>
            <hr class="bg-info">
           </div>
           <div class="col-sm-4 col-md-6 col-lg-3">
            <h4 class="text-center">color</h4>
            <hr class="bg-info">
            <select name="" class="dropdown form-control" max="34" min="0" id="">
              <option value="">--color--</option>
              <option value="s">Red</option>
              <option value="m">black</option>
              <option value="l">white</option>
              <option value="xl">yellow</option>
            </select>
            <hr class="bg-info">
           </div>
           <div class="row d-flex justify-content-around">
            @foreach($products as $product)
             <div class="col-sm-12 col-lg-4 col-md-6 mt-5" >
                       <div class="card">
                         <div class="card-body">
                           <div class="btn-list">
                             <a class="btn btn-info " href="{{url('fronted/shop_detail',$product->id)}}"><i class="fa fa-eye"></i></a>
                             <a class="btn btn-info" href="{{url('fronted/add_to_wish',$product->id)}}"><i class="fa fa-heart"></i></a>
                             <a class="btn btn-info" href="{{url('fronted/comment',$product->id)}}"><i class="fa fa-comment"></i></a>
                           </div>
                           <img src="{{url('public/admin/product/',$product->image)}}" alt="" class="img-fluid">
                           <a href="" class="btn btn-hvr-cart"> add to cart</a>
                         </div>
                       </div>
                      <p class="border">
                        <span><b>name</b> :</span><span>{{$product->name}}</span>
                        
                       <span class="ml-5"><b>price</b> : </span><del> <span>{{$product->price}}.00</span></del>
                       </p > 
                       <p class="border">
                         <span><b>disc</b> : </span><span> {{$product->discount}}.00</span>
                         <span class="ml-5"><b>netprice</b>:</span><span> 
                          {{number_format($product->price-$product->discount,2)}}</span>
                       </p>
                     </div>
                     @endforeach
                      </section>
             
                     
     <!-- footer area -->
           
              <!-- end footer -->
@endsection