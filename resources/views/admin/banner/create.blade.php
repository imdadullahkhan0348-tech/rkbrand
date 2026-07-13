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
                      <h2 class="text-center ">create form</h2>
                      <h5><a href="{{url('admin/banner/index')}}" class="btn btn-info"><i class="fa fa-forward"></i></a></h5>
                    </div>
                    <div class="card-body">
                        <form action="{{url('admin/banner/insert')}}" method="post" enctype="multipart/form-data" class="was-validated">
                            @csrf
                            <div class="form-group">
                                <label for="uname">title:</label>
                                <input type="text" class="form-control" id="uname" placeholder="Enter username" name="title" required>
                                <div class="valid-feedback">Valid.</div>
                                <div class="invalid-feedback">Please fill out this field.</div>
                            </div>
                            <div class="form-group">
                                <label for="pwd">description:</label>
                                 <textarea name="description" id="" class="form-control" cols="4" rows="4"></textarea>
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