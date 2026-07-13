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
                        <li class="breadcrumb-item active">category</li>
                        <li></li>
                      </ol>
                    </nav>                    
                      <h5><a href="{{url('admin/category/create')}}" class="btn btn-info"><i class="fa fa-backward"></i></a></h5>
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
                    <div class="card-body">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>id</th>
                                    <th>name</th>
                                    <th>create_at</th>
                                    <th>image</th>
                                    <th><i class="fa fa-pencil btn btn-info"></i></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($categorys as $category)
                                <tr>
                                    <td> {{$category->id}} </td>
                                    <td> {{$category->name}} </td>
                                    <td> {{$category->created_at}} </td>
                                    <td> <img src="{{url('public/admin/category/',$category->image)}}" width="50" alt=""></td>
                                    <td>
                                          <div class="dropdown">
                                            <button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown">
                                                <i class=" btn btn-info "><b>click here</b></i>
                                            </button>
                                            <div class="dropdown-menu">
                                                <a class="dropdown-item" href="{{url('admin/category/edit',$category->id)}}">
                                                    <i class="fa fa-edit btn btn-info" ></i></a>
                                                <a class="dropdown-item" href="{{url('admin/category/delete',$category->id)}}">
                                                    <i class="fa fa-trash btn btn-danger" ></i></a>

                                                </div>
                                            </div>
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