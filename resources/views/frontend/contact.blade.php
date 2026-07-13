@extends('frontend/master')
@section('index')  
    <section >

      <div class="container-fluid">
            <!-- main navbar area -->
            
            <!-- end of navbar area -->
               <div class="row">
                <div class="col-sm-12 col-lg-12 col-sm-12">
                <h2 class="text-center mt-1">Contact Us</h2>
                      </div>
               </div>
       <div class="row">
        <div class="col-sm-12 about">
            <h5 class="text-center text-light ">
              <span><a class="text-warning" href="">Home</a></span><span> /Contact</span>
            </h5>
        </div>
             </div>         
   </div>
   <div class="container-fluid mt-2">
    <div class="row">
        <div class="col-sm-12 col-lg-12 col-sm-12 ">
            <h1 class="text-center">
                <span class="text-warning">R.k</span> <span></span> BrandClothes House ||</span></h1>
                <h3 class="text-center"><span>Trendy cltohes for </span>
                     <span class="text-warning">man $ women</span></h3>
                     <hr class="bg-info">
        </div>

    </div>
    <div class="row">
        <div class="col-sm-12 col-lg-12 col-sm-12">
            <h1 class="text-center ">Address:</h1>
            <hr class="bg-info">
            <h4 class="text-center"><span class="text-warning">Shop # 12</span> main fateh mor chowk <br> universty Road D-I-KHAN </h4>
            <h2 class="text-center text-info"> Our location</h2>
            <iframe src="https.www.google.com/maps/embed?pb!1m18!12!1m3!...."
            width="100%" height="200"  frameborder="0"></iframe>
        </div>
    </div>
    <div class="row bg-dark">
        <div class="ol-sm-12 col-md-6 col-lg-6">
            <h2 class="text-center text-light">Contact Detail</h2>
            <hr class="bg-light">
            <h4 class="text-info ml-4"><span><a href=""><i class="fa fa-phone "></i></a></span><span class="text-light"> +923231096122</span></h4>
            <h4 class="text-info ml-4"><span><a href=""><i class="fa fa-envelope"></i></a></span>
            <span class="text-light">imdadullah@gmail.com</span></h4>
            <h4 class="text-info ml-4"><span><a href=""><i class="fa fa-whatsapp fa-brands"></i></a></i></span><span class="text-light"> +923231096122</span></h4>
        </div>
        <div class="col-sm-12 col-md-6 col-lg-6">
            <h2 class="text-center text-light">social link</h2>
            <hr class="bg-light">
            <h4 class="text-info ml-5">
               <div class="social-icons">
                  <a href="https://facebook.com" class="icon1" target="_blank">
                      <i class="fa fa-facebook fa-brands  ab"></i>
                    <span class="facebook">Facebook</span>
                  </a>
                  <a href="https://twitter.com" class="icon2" target="_blank">
                      <i class="fa fa-twitter fa-brands ab "></i>
                    <span class="twt">Twitter</span>
                  </a>
                  <a href="https://linkedin.com" class="icon3" target="_blank">
                      <i class="fa fa-linkedin fa-brands ab"></i>
                    <span class="linkd">LinkedIn</span>
                  </a>
                  <a href="https://instagram.com" class="icon4" target="_blank">
                      <i class="fa fa-instagram fa-brands ab"></i>
                    <span class="inst">instagram</span>
                  </a>
                </div>
            </h4>
        </div>
        
    </div>
    <div class="row">
        <div class=" col-sm-12 col-lg-12 col-sm-12">
             <h1 class="text-li text-center">contact form</h1>
                      <hr class="bg-danger border">

                      <form action="{{url('admin/contact/insert')}}" method="post" class="border contact-form">
                        @csrf
                        <div class="row ml-2">
                            <div class="col-lg-11 col-sm-6 ">
                                <div class="form-group">
                                  <label for="name" class="text-light ml-2 " ><b>name</b>:</label>
                                  <input type="text" class="form-control  footer-input"
                                   placeholder="Enter your name" name="name">
                                </div>

                            </div>
                            <div class="col-lg-11 col-sm-6 ">
                                <div class="form-group">
                                <label for="email" class="text-light ml-2"><b>Email address</b>:</label>
                                <input type="email" class="form-control footer-input"
                                 placeholder="Enter email" name="email">
                              </div>

                            </div>
                        </div>
                        <div class="row ml-2">
                            <div class="col-lg-11 col-sm-6">
                                <div class="form-group">
                                  <label for="pwd" class="text-light ml-2"><b>Password</b>:</label>
                                  <input type="password" class="form-control footer-input"
                                   placeholder="Enter password" name="Password">
                                </div>

                            </div>
                            <div class="col-lg-11 col-sm-6">
                                <div class="form-group">
                                  <label for="pwd" class="text-light ml-2"><b>message</b>:</label>
                                  <input type="message" class="form-control footer-input"
                                   placeholder="Enter message" name="message">
                                </div>

                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary form-button mb-2 ml-4">Submit</button>
                      </form>
                    </div>
        </div>
    </div>
      </section>
@endsection