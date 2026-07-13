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
                    <h5><a href="{{url('admin/category/')}}" class="btn btn-info"><i class="fa fa-forward"></i></a></h5>
                    </div>
                    <div class="card-body">
                        <form action="{{url('admin/category/insert')}}" method="post" enctype="multipart/form-data" class="was-validated">
                            @csrf
                            <div class="form-group">
                                <label for="uname">name:</label>
                                <input type="text" class="form-control" id="uname" placeholder="Enter username" name="name" required>
                                <div class="valid-feedback">Valid.</div>
                                <div class="invalid-feedback">Please fill out this field.</div>
                            </div>
                            <div class="form-group">
                              <label for="uname">image:</label>
                              <input type="file" class="form-control" name="image" required>
                              <div class="valid-feedback">Valid.</div>
                              <div class="invalid-feedback">Please fill out this field.</div>
                            </div>
                            
                          
                            
                            <button type="submit" class="btn btn-primary">Submit</button>
                            </form>
                    </div>
                </div>
                </div>
            </main>
  @endsection