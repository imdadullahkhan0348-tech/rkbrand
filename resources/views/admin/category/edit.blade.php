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
                        <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                        <li class="breadcrumb-item active">category</li>
                        <li></li>
                      </ol>
                    </nav>
                    </div>
                    <div class="card-body">
                        <form action="{{url('admin/category/update',$edit->id)}}" method="post" enctype="multipart/form-data" class="was-validated">
                            @csrf
                            <div class="form-group">
                                <label for="uname">name:</label>
                                <input type="text" class="form-control"  value="{{$edit->name}}" name="name" >
                                <div class="valid-feedback">Valid.</div>
                                <div class="invalid-feedback">Please fill out this field.</div>
                            </div>
                           
                            <div class="form-group">
                                <label for="uname">image:</label>
                                <input type="file" class="form-control" name="image" >
                                <input type="hidden" name="old_image" value="{{$edit->image}}" >
                                <div class="valid-feedback">Valid.</div>
                                <div class="invalid-feedback">Please fill out this field.</div>
                            </div>
                              <div class="form-group">
                                <label for="uname">created_at:</label>
                                <input type="text" class="form-control" value="{{$edit->created_at}}" name="created_at" >
                                <div class="valid-feedback">Valid.</div>
                                <div class="invalid-feedback">Please fill out this field.</div>
                            </div>
                           
                            
                            
                            <button type="submit" class="btn btn-primary">update</button>
                            </form>
                    </div>
                </div>
                </div>
            </main>
  @endsection