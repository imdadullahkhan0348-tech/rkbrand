@extends('admin/inc/master')
@section('content')
            <main>
                
                @if(Session::has('insert'))
                <div class="alert alert-primary">{{Session()->get('insert')}}</div>
                @endif
                @if(Session::has('update'))
                <div class="alert alert-info">{{Session()->get('update')}}</div>
                @endif
                @if(Session::has('delete'))
                <div class="alert alert-danger">{{Session()->get('delete')}}</div>
                @endif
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
                        <li class="breadcrumb-item active">Team</li>
                        <li></li>
                      </ol>
                    </nav>
                      <h5><a href="{{url('admin/team/create')}}" class="btn btn-info"><i class="fa fa-backward"></i></a></h5>
                    </div>
                    <div class="card-body">
                      <table class="table table-bordered">
                        <tr>
                          <thead>
                            <th>id</th>
                            <th>name</th>
                            <th>prfession</th>
                            <th>image</th>
                            <th><i class="fa fa-pencil btn btn-info"></i></th>
                          </thead>
                        </tr>
                        <tbody>
                            @foreach($teams as $team)
                            <tr>
                                <td>{{$team->id}}</td>
                                <td> {{$team->name}} </td>
                                <td> {{$team->profession}} </td>
                                <td> 
                                    <img src="{{url('public/admin/team/',$team->image)}}" width="50" 
                                    class="img-fluid" alt="">
                                </td>

                                <td>
                                    <div class="dropdown">
                            <button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown">
                                <i class=" btn btn-info "><b>click here</b></i>
                            </button>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="{{url('admin/team/edit',$team->id)}}">
                                    <i class="fa fa-edit btn btn-info" ></i></a>
                                <a class="dropdown-item" href="{{url('admin/team/delete',$team->id)}}">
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