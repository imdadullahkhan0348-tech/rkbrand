  @extends('admin/inc/master')
  @section('content')
  <div class="body">
   <div class="container-fluid">
    <div class="row">
        <div class="col-sm-12">
            <main>

                <div class="row">
                <div class="col-sm-3">
                  @include('admin/inc/sidbar')
                   
                </div>
                <div class="col-sm-9 col-lg-9 mt-2">
                       <div class="row mt-2">
            <div class="col-sm-12">
                <h4>Profile</h4>
                <h6><a href="{{url('admin/inc/dashboard')}}">home / </a><a href="">Users / </a><span>profile</span></h5>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-4">
                <div class="card">
                    <div class="card-body profile ml-2">
                        <img src="{{url('public/assets/image/prfile.jpg')}}"    class="img-fluid w-50 h-50 ml-5 profile-img">
                        <h5 class=" ml-5">IMK Developer</h5>
                        <span class=" ml-5">Web Developer</span>
                <p class=" ml-5">
                    <a href="" class="">

                        <i class="fa fa-facebook fa-brands border"></i>
                    </a>
                    <a href="">

                        <i class="fa fa-instagram fa-brands border"></i>
                    </a>
                    <a href="">

                        <i class="fa fa-twitter fa-brands border"></i>
                    </a>
                    <a href="">

                        <i class="fa fa-linkedin fa-brands border"></i>
                    </a>
                </p>
                    </div>
                </div>
            
            </div>
            <div class="col-sm-8">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm-12">
                                 <ul class="nav">
                                    <li class="nav-item">
                                    <a class="nav-link text-dark" href="#">Overview</a>
                                    </li>
                                    <li class="nav-item">
                                    <a class="nav-link text-dark" href="#">Edit profile</a>
                                    </li>
                                    <li class="nav-item">
                                    <a class="nav-link text-dark" href="#">Sittings</a>
                                    </li>
                                    <li class="nav-item">
                                    <a class="nav-link text-dark" href="#"> change Password </a>
                                    </li>
                                    
                                </ul>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-sm-12">
                                <h4 class="text-success">About</h4>
                                <span class="">
                                    This is Rk brand clothes shop.You can visit our shop for brand clothes
                                    . We have a good quality of woman ,man and baby with low price .
                                </span>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-12">
                                <h4 class="mt-2">  Profile details</h4>
                                <div class="row">
                                    <div class="col-sm-4 prof_det"> Name</div>
                                    <div class="col-sm-8"> <span>Imdadullah</span></div>
                                </div>
                                <div class="row mt-1">
                                    <div class="col-sm-4 prof_det"> Shop</div>
                                    <div class="col-sm-8"> <span>Rkbrand shop</span></div>
                                </div>
                                <div class="row mt-1">
                                    <div class="col-sm-4 prof_det"> country</div>
                                    <div class="col-sm-8"> <span>Afghanistan</span></div>
                                </div>
                                <div class="row  mt-1">
                                    <div class="col-sm-4 prof_det"> Address</div>
                                    <div class="col-sm-8"> <span>Fatha mor  gomal universty dik</span></div>
                                </div>
                                <div class="row  mt-1">
                                    <div class="col-sm-4 prof_det"> Phone</div>
                                    <div class="col-sm-8"> <span>+923231096144</span></div>
                                </div>
                                <div class="row  mt-1">
                                    <div class="col-sm-4 prof_det"> Email</div>
                                    <div class="col-sm-8"> <span>Rkbrand@gmail.com</span></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
         
            </div>
        </div>
                
        @include('admin/inc/dashfooter')
                </div>
                </div>
            </main>

        </div>
    </div>
  </div>
  </div>

     
    @endsection