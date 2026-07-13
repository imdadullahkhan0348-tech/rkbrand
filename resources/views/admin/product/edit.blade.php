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
                        <form action="{{url('admin/product/update',$edit->id)}}" method="post" enctype="multipart/form-data" class="was-validated">
                            @csrf
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                    <label for="uname"> product name:</label>
                                    <input type="text" class="form-control" value="{{$edit->name}}" name="name" >
                                    <div class="valid-feedback">Valid.</div>
                                    <div class="invalid-feedback">Please fill out this field.</div>
                                  </div>
                                </div>
                                <div class="col-sm-6">
                                   
                                    <div class="form-group">
                                      <label for="">price</label>
                                      <input type="text" name="price" class="form-control" value="{{$edit->price}}" >
                                     <div class="valid-feedback">Valid.</div>
                                     <div class="invalid-feedback">Please fill out this field.</div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                    <label for="uname"> discount:</label>
                                    <input type="text" class="form-control" value="{{$edit->discount}}"  name="discount" >
                                    <div class="valid-feedback">Valid.</div>
                                    <div class="invalid-feedback">Please fill out this field.</div>
                                  </div>
                                </div>
                                 <div class="col-sm-6">
                                    <div class="form-group">
                                    <label for="uname"> color:</label>
                                    <input type="text" class="form-control" id="uname" value="{{$edit->color}}"  name="color" >
                                    <div class="valid-feedback">Valid.</div>
                                    <div class="invalid-feedback">Please fill out this field.</div>
                                  </div>
                                </div>
                          
                            </div>
                            <div class="row">
                              <div class="col-sm-6">
                                    <div class="form-group">
                                      <label for="">discription</label>
                                      <textarea name="description" class="form-control"
                                       id="" cols="3" rows="3">
                                        {{$edit->description}}
                                      </textarea>
                                     <div class="valid-feedback">Valid.</div>
                                     <div class="invalid-feedback">Please fill out this field.</div>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                    <label for="uname">image:</label>
                                    <input type="file" class="form-control"  name="image">
                                    <input type="hidden" class="form-control" value="{{$edit->image}}"  name="old_image">
                                    <div class="valid-feedback">Valid.</div>
                                    <div class="invalid-feedback">Please fill out this field.</div>
                                  </div>
                                </div>
                              </div>
                            <button type="submit" class="btn btn-primary">Submit</button>
                            </form>
                    </div>
                </div>
                </div>
            </main>
  @endsection