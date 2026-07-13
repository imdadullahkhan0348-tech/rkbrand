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
                    </div>
                    <div class="card-body">
                        <form action="{{url('admin/contact/update',$edit->id)}}" method="post" class="border contact-form">
                        @csrf
                        <div class="row ml-2">
                            <div class="col-lg-11 ">
                                <div class="form-group">
                                  <label for="name" class="text-light ml-2 " ><b>name</b>:</label>
                                  <input type="text" class="form-control  footer-input"
                                   placeholder="Enter your name" value="{{$edit->name}}" name="name">
                                </div>

                            </div>
                            <div class="col-lg-11">
                                <div class="form-group">
                                <label for="email" class="text-light ml-2"><b>Email address</b>:</label>
                                <input type="email" class="form-control footer-input"
                                 placeholder="Enter email" value="{{$edit->email}}" name="email">
                              </div>

                            </div>
                        </div>
                        <div class="row ml-2">
                            <div class="col-lg-11">
                                <div class="form-group">
                                  <label for="pwd" class="text-light ml-2"><b>Password</b>:</label>
                                  <input type="password" class="form-control footer-input"
                                   placeholder="Enter password" value="{{$edit->password}}" name="Password">
                                </div>

                            </div>
                            <div class="col-lg-11">
                                <div class="form-group">
                                  <label for="pwd" class="text-light ml-2"><b>message</b>:</label>
                                  <input type="message" class="form-control footer-input"
                                   placeholder="Enter message" value="{{$edit->message}}" name="message">
                                </div>

                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary form-button mb-2 ml-4">Submit</button>
                      </form>
                    </div>
                </div>
                </div>
            </main>
  @endsection