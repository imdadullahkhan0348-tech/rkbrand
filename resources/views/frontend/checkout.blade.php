@extends('frontend/master')
@section('index')
@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
    <section >

     <div class="container-fluid">
            <!-- main navbar area -->
  </div>
     <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12 m ">
                <h2 class="text-center mt-1">checkout</h2>
            </div>
        </div>
        <div class="row">
        <div class="col-sm-12 about">
            <h5 class="text-center text-light ">
              <span><a class="text-warning" href="">Home</a></span><span> /checkout</span>
            </h5>
        </div>
        </div>
        </div>
    </div>
    <div class="container bg-light mt-3">
        <div class="row">
            <div class="col-sm-6">
                <h3>Account Login</h3>
                <hr class="bg-danger">
                <p>

                    <a href="" class="text-dark">Click here to Login here</a>
                </p>
            </div>
            <div class="col-sm-6">
                <h3>Create New account</h3>
                  <hr class="bg-danger">
                <p>
                <a href="" class="text-dark">Click here to Register here</a>
                </p>

    
            </div>
        </div>
        <div class="row">
            <div class="col-sm-6">
                <h2>Billing Address</h2>
                <hr class="bg-dark ">
                  <form action="{{url('fronted/check')}}" method="post">
                    @csrf
                        <div class="row ">
                            <div class="col-lg-12 col-sm-12 col-md-12">
                                <div class="form-group">
                                  <label for="name" class=" ml-2 " ><b>username</b>*</label>
                                  <input type="text" class="form-control  btn-lg"
                                   placeholder="Enter your name" id="name" name="name">
                                </div>
                            </div>
                            <div class="col-lg-12  col-sm-12 col-md-12">
                                <div class="form-group">
                                <label for="email" class=" ml-2"><b>Email address</b>*</label>
                                <input type="email" class="form-control  btn-lg"
                                 placeholder="Enter email" id="email" name="email">
                              </div>

                            </div>
                        </div>
                        <div class="row ">
                            <div class="col-lg-12  col-sm-12 col-md-12">
                                <div class="form-group">
                                  <label for="pwd" class=" ml-2"><b>address</b>*</label>
                                  <input type="address" class="form-control  btn-lg"
                                   placeholder="Enter password" id="pwd" name="address">
                                </div>
                            </div>
                            <div class="col-lg-12  col-sm-12 col-md-12">
                                <div class="form-group">
                                  <label for="pwd" class=" ml-2"><b>address2</b>*</label>
                                  <input type="message" class="form-control btn-lg"
                                   placeholder="Enter message" id="message" name="address2">
                                </div>
                            </div>
                        </div>
                        <div class="row ">
                            <div class="col-lg-4 col-md-6 col-sm-6">
                                <div class="form-group">
                                  <label for="pwd" class=" ml-2"><b>Country</b>*</label>
                                  <select name="Country" class="form-control" id="">
                                    <option value="">--country--</option>
                                    <option value="afghanistan">afghanistan</option>
                                    <option value="pakistan">pakistan</option>
                                    <option value="india">india</option>
                                    <option value="usa">usa</option>
                                  </select>

                                </div>

                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6">
                                <div class="form-group">
                                  <label for="pwd" class=" ml-2"><b>city</b>*</label>
                                  <select name="city" class="form-control" id="">
                                    <option value="">--city--</option>
                                    <option value="kpk">kpk</option>
                                    <option value="sindh">sindh</option>
                                    <option value="punjab">punjab</option>
                                    <option value="balochistan">balochistan</option>
                                  </select>

                                </div>

                            </div>
                            <div class="col-lg-4 col-md-7 col-sm-9">
                            <div class="form-group">
                                <label for="">zipcode</label>
                                <input type="text" name="zipcode" class="form-control" id="">
                            </div>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                              <div class="col-sm-12">
                                <input type="checkbox" name="">
                                <span>this is my shipping area same as billing address</span>
                                <br>
                                <input type="checkbox" name="">
                                <span>Click for next page for more information</span>
                              </div>
                        </div>
                        <hr>
                            <div class="row">
                              <div class="col-sm-12">
                                <p>payment</p>
                                <p>
                                  <input type="radio"> <span>Credit card</span>
                                </p>
                                <p>
                                  <input type="radio"> <span>Cash card</span>
                                </p>
                                <p>
                                  <input type="radio"> <span>paybail</span>
                                </p>
                              </div>
                            </div>
                        <div class="row">
                          <div class="col-sm-6">
                            <label for="">Name on card</label>
                            <input type="text" name="card" class="form-control" id=""> 
                            <span>full credit card displayed here</span>

                          </div>
                          <div class="col-sm-6">
                            <label for="">credit card number</label>
                            <input type="text" name="card" class="form-control" id="">
                          </div>

                        </div>
                        <div class="row">
                                <div class="col-sm-4 offset-1">
                                  <label for="">Expiration</label>
                                  <input type="text" class="form-control " name="" id="">
                                </div>
                                <div class="col-sm-4 offset-3">
                                  <label for="">Cvv</label>
                                  <input type="text" class="form-control" name="" id="">
                                </div>
                        </div>
                        <hr>
                        <div class="row">
                          <div class="col-sm-6">
                                    <h2>shipping method</h2>
                                    <hr class="bg-dark">
                          </div>
                        </div>
                        <div class="row">
                          <div class="col-sm-4">
                          <input type="radio" name="" id=""> <span>standard delivery</span>
                          <p>(4-7 bussiness days)</p>
                          </div>
                          <div class="col-sm-2"><h5>free</h5>
                          </div>
                        </div>
                        <div class="row">
                          <div class="col-sm-4">
                          <input type="radio" name="" id=""> <span>Express delivery</span>
                          <p>(3-7 bussiness days)</p>
                          </div>
                          <div class="col-sm-2"><h5>$20</h5>
                          </div>
                        </div>
                        <div class="row">
                          <div class="col-sm-4">
                          <input type="radio" name="" id=""> <span>Net bussiness day</span>
                          </div>
                          <div class="col-sm-2"><h5>$30</h5>
                          </div>
                        </div>
                        <hr>

                            <button type="submit" class="btn btn-primary form-button mb-2 ml-4">Submit</button>
                        </div>
                      </form>
            </div>
        </div>
    </div>
@endsection