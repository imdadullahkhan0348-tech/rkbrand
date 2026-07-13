
@extends('frontend/master')
@section('index')
<div class="container-fluid">
            <!-- main navbar area -->
           
            <!-- end of navbar area -->
    @if(Session::has('item'))
    <div class="alert alert-primary text-dark">{{Session()->get('item')}}</div>
    @endif
    @if(Session::has('removeitem'))
    <div class="alert alert-primary text-dark">{{Session()->get('removeitem')}}</div>
    @endif
        <section>

     <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12 m ">
                <h2 class="text-center mt-1">Cart</h2>
            </div>
        </div>
        <div class="row">
         <div class="col-sm-12 about">
            <h5 class="text-center text-light ">
              <span><a class="text-warning" href="">Home</a></span><span> /Cart</span>
            </h5>
         </div>
        </div>
        </div>
    </div>
    <div class="container mt-3">
        <div class="row">
            <div class="col-sm-12">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>id</th>
                            <th>user_id</th>
                            <th>name</th>
                            <th>image</th>
                            <th>price</th>
                            <th>quantity</th>
                            <th>total</th>
                            <th>Remove</th>
                        </tr>
                        </thead>
                        <tbody>
                            
                                   @php
                                $userid = session('rklogin')->id;
                              $cartitem=\Cart::Session($userid)->getcontent();
                              $discount=null;
                             @endphp
                            @foreach($cartitem as $cart)
                            @php
                            $discount+=$cart->attributes->discount;
                            $dumy= explode('-',$cart->id);
                            $product_id = $dumy[0];
                            $image=DB::table('products')->where('id',$product_id)->pluck('image')->first();
                            @endphp

                            <tr>
                                <td>{{$cart->id}}</td>
                               
                                <td>{{$cart->name}}</td>
                                
                                <td><img src="{{url('public/admin/product/',$image)}}" class="img-fluid" width="40" alt=""></td>
                                <td>{{$cart->price}}</td>
                                <td>{{$cart->quantity}}</td>
                                <td>{{$cart->price* $cart->quantity}}</td>
                                <td><a href="{{url('fronted/remove',$cart->id)}}"><i class="fa fa-times"></i></a></td>
                            </tr>
                            @endforeach
                        </tbody>   
                </table>
            </div>
        </div>
      
        <div class="row">
            <div class="col-sm-5">
                <div class="input-group mb-3">
                    <input type="text" class="form-control" placeholder="Enter your coupen code here">
                <div class="input-group-prepend">
                 <button class="btn btn-outline-primary btn-lg form-button " type="button">Apply Coupen</button>
                 </div>
                </div>
            </div>
            <div class="col-sm-3 offset-4">
                 <button class="btn btn-outline-primary text-light btn-lg form-button " type="button">update cart</button>
                 <h4 class="mt-3">Order summary</h4>
                 <hr>
                 <p><span><b>Sub total</b></span><span class="offset-5">${{\Cart::gettotal()}}.00</span></p>
                 <p><span><b>Discount</b></span><span class="offset-5">${{$discount}}.00</span></p>
                 <hr>
                 <p><span><b>CoupenDisc</b></span><span class="offset-4">$103.00</span></p>
                 <p><span><b>Tax</b></span><span class="offset-7">$10.00</span></p>
                 <hr>
                 <p><span class="text-danger"><b>Grand total</b></span><span class="offset-5">${{\Cart::gettotal()}}.00</span></p>
                <a class="btn btn-outline-primary offset-7 text-light btn-lg form-button"
                 href="{{url('fronted/checkout')}}" type="button">checkout</a>

            </div>
        </div>
    </div>
     </section>
    @endsection