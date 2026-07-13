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
                    <h5><a href="{{url('admin/product/index')}}" class="btn btn-info"><i class="fa fa-forward"></i></a></h5>
                    </div>
                    <div class="card-body">
                        <form action="{{url('admin/product/insert')}}" method="post" enctype="multipart/form-data" class="was-validated">
                            @csrf
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                    <label for="uname"> category_id:</label>
                                    <select name="category_id" class="form-control" id="">
                                      <option value="">--category--</option>
                                      @php 
                                      $categorys=DB::table('categories')->get();
                                      @endphp
                                      @foreach($categorys as $category)
                                      <option value="{{$category->id}}">{{$category->name}}</option>
                                      @endforeach
                                    </select>
                                    <div class="valid-feedback">Valid.</div>
                                    <div class="invalid-feedback">Please fill out this field.</div>
                                  </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                    <label for="uname"> product name:</label>
                                    <input type="text" class="form-control" id="uname" name="name" required>
                                    <div class="valid-feedback">Valid.</div>
                                    <div class="invalid-feedback">Please fill out this field.</div>
                                  </div>
                                </div>
                                
                            </div>
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                    <label for="uname"> discount:</label>
                                    <input type="text" class="form-control" id="uname"  name="discount" >
                                    <div class="valid-feedback">Valid.</div>
                                    <div class="invalid-feedback">Please fill out this field.</div>
                                  </div>
                                </div>
                                <div class="col-sm-6">
                                   
                                    <div class="form-group">
                                      <label for="">price</label>
                                      <input type="text" name="price" class="form-control" id="">
                                     <div class="valid-feedback">Valid.</div>
                                     <div class="invalid-feedback">Please fill out this field.</div>
                                    </div>
                                </div>
                                
                            </div>
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                    <label for="uname">image:</label>
                                    <input type="file" class="form-control"  name="image">
                                    <div class="valid-feedback">Valid.</div>
                                    <div class="invalid-feedback">Please fill out this field.</div>
                                  </div>
                                </div>
                                <div class="col-sm-6">
                                  <div class="form-group">
                                      <label for="">related_image</label>
                                      <input type="file" name="related_image[]" multiple class="form-control" id="">
                                     <div class="valid-feedback">Valid.</div>
                                     <div class="invalid-feedback">Please fill out this field.</div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                              <div class="col-sm-6">
                                    <div class="form-group">
                                    <label for="uname"> color:</label>
                                    <input type="text" class="form-control" id="uname"  name="color" >
                                    <div class="valid-feedback">Valid.</div>
                                    <div class="invalid-feedback">Please fill out this field.</div>
                                  </div>
                                </div>
                              
                              <div class="col-sm-6">
                               
                                    <div class="form-group">
                                      <label for="">discription</label>
                                      <textarea name="description" class="form-control" id="" cols="3" rows="3">

                                      </textarea>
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