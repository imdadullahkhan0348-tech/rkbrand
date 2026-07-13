@extends('admin/inc/master')
@section('content')
            <main>
                
                <div class="row">
                  <div class="col-sm-3">
                     @include('admin/inc/sidbar')
                  </div>

                <div class="col-sm-9 col-lg-9 mt-2">
                  <div class="card">
                    <div class="card-body">
                      <a href="{{url('admin/product/index')}}" class="btn btn-dark mb-2">Go back </a>
                      <div class="row">
                        <div class="col-sm-4">
                          <div class="card ">
                            <div class="card-body">
                              <img src="{{url('public/admin/product/', $details->image)}}" alt="">
                            </div>
                          </div>
                          <!-- Button to Open the Modal -->
                            <button type="button" class="btn btn-danger mt-3" data-toggle="modal" data-target="#myModal">
                              <b>More image</b> <i class=" fa fa-eye"></i>
                            </button>

                            <!-- The Modal -->
                            <div class="modal " id="myModal">
                              <div class="modal-dialog">
                                <div class="modal-content">

                                  <!-- Modal Header -->
                                  <div class="modal-header">
                                    <h4 class="modal-title">multiple image</h4>
                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                  </div>

                                  <!-- Modal body -->
                                  <div class="modal-body">
                                    <div class="row">
                                      @foreach($moreimage as $image)
                                      <div class="col-sm-4">
                                        <img src="{{url('public/admin/product/multy_image/',$image->image)}}" class="img-fluid" alt="imag2">
                                      </div>
                                     @endforeach
                                    </div>
                                  </div>

                                  <!-- Modal footer -->
                                  <div class="modal-footer">
                                    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                  </div>

                                </div>
                              </div>
                            </div>
                        </div>
                        <div class="col-sm-8  ">
                          <div class="row align-items-center">
                            <div class="col-sm-4"><h4><span class=" ">cate_id:</span> </h4> </div>
                            <div class="col-sm-6"> </h5> <span class=" ">{{$details->category_id}}</span> </h5></div>
                            <div class="col-sm-4"><h4><span class=" ">product id:</span> </h4> </div>
                            <div class="col-sm-6"> </h5> <span class=" ">{{$details->id}}</span> </h5></div>
                            <div class="col-sm-4"><h4><span class=" ">product name:</span> </h4> </div>
                            <div class="col-sm-6"> </h5> <span class=" ">{{$details->name}}</span> </h5></div>
                            <div class="col-sm-4"><h4><span class="">price:</span></h4></div>
                            <div class="col-sm-6"><h5>  <span class=" ">{{$details->price}}</span></h5></div>
                            <div class="col-sm-4"><h4><span class="">color:</span> </h4></div>
                            <div class="col-sm-6"> <h5><span class=" ">{{$details->color}}</span></h5></div>
                            <div class="col-sm-4"><h4><span class="">discount:</span> </h4></div>
                            <div class="col-sm-6"> <h5><span class=" ">{{$details->discount}}</span></h5></div>
                            <div class="col-sm-4">  <h4><span class="">description:</span></h4></div>
                            <div class="col-sm-6"> <h5><span>{{$details->description}}</span></h5></div>

                          </div>
                        </div>
                      </div>
                    </div>
                </div>
                </div>
            </main>
  @endsection