@extends('frontend/master')
@section('index')

@if(session('wish'))
    <div class="alert alert-success mt-2">
        {{ session('wish') }}
    </div>
@endif
@if(session('success'))
    <div class="alert alert-success mt-2">
        {{ session('success') }}
    </div>
@endif


    <!-- Start All Title Box -->
         <section >

   <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12 m ">
                <h2 class="text-center mt-1">Whishlist</h2>
            </div>
        </div>
        <div class="row">
          <div class="col-sm-12 about">
            <h5 class="text-center text-light ">
              <span><a class="text-warning" href="">Home</a></span><span> /Whishlist</span>
            </h5>
          </div>
         </div>
        </div>
   
    <!-- End All Title Box -->

    <!-- Start Wishlist  -->
     
    <div class="wishlist-box-main">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="table-main table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>id</th>
                                    <th>productid</th>
                                    <th>userid</th>
                                    <th>Images</th>
                                    <th>Product Name</th>
                                    <th>Unit Price </th>
                                    <th>Stock</th>
                                    <th>Add Item</th>
                                    <th>Remove</th>
                                </tr>
                            </thead>
                            <tbody>

                             @php
                            $userid = session('rklogin')->id;
                            $wishlist = DB::table('wish')
                            ->join('products', 'wish.product_id', '=', 'products.id')
                            ->where('wish.user_id', $userid)
                            ->get();
                            
                            
                            @endphp
                        
    


                              @foreach($wishlist as $item)

                                <tr>
                                    <td>{{$item->id}}</td>
                                    <td>{{$item->product_id}}</td>
                                    <td>{{$userid}}</td>
                                    <td class="thumbnail-img">
                                        <a href="#">
									<img class="img-fluid"
                                     src="{{url('public/admin/product/',$item->image)}}" width="40" alt="" />
								</a>
                                    </td>
                                    <td class="name-pr">
                                        <a href="#">
                                            {{$item->name}}
                                     
								</a>
                                    </td>
                                    <td class="price-pr">
                                        {{$item->price}}
                                    </td>
                                    <td class="quantity-box">In Stock</td>
                                    <td class="add-pr">
                                        <a class="btn btn-light hvr-hover"
                                         href="{{url('fronted/addtocart',$item->product_id)}}">Add to Cart</a>
                                    </td>
                                    <td class="remove-pr">
                                        <a href="{{url('fronted/removewish',$item->product_id)}}" 
                                        onclick="return confirm('Are you sure to remove this item?')">
									<i class="fas fa-times text-danger"></i>
								</a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
     </section>
    

    <!-- End Wishlist -->
     @endsection

   