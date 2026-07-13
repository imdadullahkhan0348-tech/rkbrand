@extends('admin/inc/master')
@section('content')
            <main>
                
                <div class="row">
                  <div class="col-sm-3">
                     @include('admin/inc/sidbar')
                  </div>

                <div class="col-sm-9 col-lg-9 mt-2">
                  <div class="card">
                    <div class="card-header">
                      <nav>
                      <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{url('admin/inc/dashboard')}}">Home</a></li>
                        <li class="breadcrumb-item active">Product</li>
                        <li></li>
                      </ol>
                    </nav>                    
                      <h5><a href="{{url('admin/product/create')}}" class="btn btn-info"><i class="fa fa-backward"></i></a></h5>
                    </div>
                    @if(Session::has('insert'))
                    <div class="alert alert-primary">{{Session()->get('insert')}}</div>
                    @endif
                    @if(Session::has('update'))
                    <div class="alert alert-info">{{Session()->get('update')}}</div>
                    @endif
                    @if(Session::has('delete'))
                    <div class="alert alert-dark">iteem id deleted</div>
                    @endif
                    @if(Session::has('status'))
                    <div class="alert alert-danger">{{Session()->get('status')}}</div>
                    @endif
                    <div class="card-body">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>id</th>
                                    <th>name</th>
                                 
                                    <th>image</th>
                                    <th>status</th>
                                    <th class="table-dark"><i class="fa fa-pencil btn btn-info"></i></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($products as $product)
                                <tr>
                                    <td> {{$product->id}} </td>
                                    <td> {{$product->name}} </td>

                                    <td>
                                         <img src="{{url('public/admin/product/',$product->image)}}" 
                                         width="50" alt="">


                                        </td>
                                   

                                        <td>
                                          @if($product->status == 0)
                                          <a href="{{url('admin/product/status/'. $product->id .'?status=1')}}" 
                                          class="btn btn-info">active</a>
                                          @else
                                          <a href="{{url('admin/product/status/'. $product->id .'?status=0')}}"
                                           class="btn btn-warning">deactive</a>
                                           @endif
                                        </td>
                                        <td class="table-dark">
                                         <a class="" href="{{url('admin/product/edit',$product->id)}}">
                                                    <span><i class="fa fa-edit  text-info" ></i></span>
                                                  </a>
                                                <a class="" href="{{url('admin/product/delete',$product->id)}}">
                                                   <span> <i class="fa fa-trash text-danger " ></i></span>
                                                  </a>
                                                <a class="" href="{{url('admin/product/detail',$product->id)}}">
                                                   <span> <i class="fa fa-eye text-info" ></i></span>
                                                  </a>

                                                
                                    </td>

                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                </div>
            </main>
  @endsection