  @extends('admin/inc/master')
  @section('content')
   @if(Session::has('login'))
            <div class="alert alert-primary text-dark">{{Session()->get('login')}}</div>
     @endif
  <div class="body">
   <div class="container-fluid">
    <div class="row">
        <div class="col-sm-12">
            <main>

                <div class="row">
                <div class="col-sm-3">
                  @include('admin/inc/sidbar')
                   
                </div>
                <div class="col-sm-9 col-lg-9 mt-2">
                  <div class="card">
                    <div class="card-header">
                      <h2 class="text-center"> View All Items</h2>
                    </div>
                    <div class="card-body">
                      <div class="cards mb-3">
                        <div class="row">
                          <div class="col-sm-6">
                            <div class="card">
                              <h3>Products</h3>
                              <p class="text-dark">Total Product:<span class="text-warning">  {{$products}}</span></p>
                              <p class="text-dark">Active Product: <span class="text-warning"> {{$active}}</span> </p>
                              <p class="text-dark">Out of Stock: <span class="text-warning">  8</span></p>
                              <a href="{{url('admin/product/index')}}"><i class="fa fa-eye"></i></a>
                            </div>
                          </div>
                          <div class="col-sm-6">
                              <div class="card">
                              <h3 class="text-dark">Categories</h3>
                              <p class="text-dark">Total Categories: <span class="text-warning">  {{$categories}}</span></p>
                              <p class="text-dark">popular product: <span class="text-warning"> {{$name_cat}}</span></p>
                              <p class="text-dark">Most Popular: <span class="text-warning">  {{$popular_cat}}</span> </p>
                              <a href="{{url('admin/category/index')}}"><i class="fa fa-eye"></i></a>
                            </div>
                          </div>
                        </div>
                        </div>
                         <div class="cards">
                        <div class="row">
                          <div class="col-sm-6">
                            <div class="card">
                              <h3>Order</h3>
                              <p class="text-dark">Total order:<span class="text-warning">  {{$order}}</span></p>
                              <p class="text-dark">Active Product: <span class="text-warning"> {{$active}}</span> </p>
                              <p class="text-dark">Out of Stock: <span class="text-warning">  8</span></p>
                              <a href="{{url('admin/product/index')}}"><i class="fa fa-eye"></i></a>
                              
                            </div>
                          </div>
                          
                          
                          </div>
                        </div>
                        </div>


                    </div>
                  </div>
                </div>
                </div>
            </main>
        </div>
    </div>
  </div>
  </div>
  @endsection