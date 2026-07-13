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
                    </div>
                    <div class="card-body">
                        <form action="{{url('admin/team/update',$edit->id)}}" method="post" enctype="multipart/form-data" class="was-validated">
                            @csrf
                            <div class="form-group">
                                <label for="uname">name:</label>
                                <input type="text" class="form-control" id="uname" value="{{$edit->name}}" name="name" >
                                <div class="valid-feedback">Valid.</div>
                                <div class="invalid-feedback">Please fill out this field.</div>
                            </div>
                            <div class="form-group">
                                <label for="pwd">proffession:</label>
                                 <input type="text" name="proffession" value="{{$edit->profession}}"  class="form-control">
                                <div class="valid-feedback">Valid.</div>
                                <div class="invalid-feedback">Please fill out this field.</div>
                            </div>
                            <div class="form-group">
                                <label for="uname">image:</label>
                                <input type="file" class="form-control" name="image" >
                                <input type="hidden" class="form-control" value="{{$edit->image}}" name="old_image">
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