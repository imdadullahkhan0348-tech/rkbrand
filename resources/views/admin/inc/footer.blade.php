<style>
  html {
  scroll-behavior: smooth;
}
.button{
  position: fixed;
  z-index: -100px;
  right: 14px;
  bottom: 20px;


}
</style>
<!-- footer area -->
              <div class="container-fluid mt-2 position-relative">
                <div class="footer ">
                  <div class="row d-flex justify-content-around bg-dark">
                    <div class="col-sm-12 col-lg-3 col-md-4 col-12 footer-card">
                      <h5 class="text-light text-center">contact form</h5>
                      <hr class="bg-danger border">

                      <form action="{{url('admin/contact/insert')}}" method="post">
@csrf
                        <div class="form-group">
                          <label for="name" class="text-light" >name:</label>
                          <input type="text" class="form-control  footer-input"
                           placeholder="Enter your name"  name="name">
                        </div>
                          <div class="form-group">
                            
                          <label for="email" class="text-light">Email address:</label>
                          <input type="email" class="form-control footer-input" placeholder="Enter email" name="email">
                        </div>
                        <div class="form-group">
                          <label for="pwd" class="text-light">Password:</label>
                          <input type="password" class="form-control footer-input" placeholder="Enter password"
                           name="pwd">
                        </div>
                        <div class="form-group">
                          <label for="pwd" class="text-light">message:</label>
                          <input type="message" class="form-control footer-input"  placeholder="Enter message"
                           name="message">
                        </div>
                        <button type="submit" class="btn btn-primary form-button mb-1">Submit</button>
                      </form>
                    </div>
                    <div class="col-sm-12 col-lg-3 col-md-4 col-12 footer-card">
                      <h5 class="text-center text-light">contact us</h5>
                      <hr class="bg-danger border">
                      <ul class="nav flex-column mt-4">
                        <li class="nav-link"><a class="nav-item text-light" href="#">
                          <h5 ><i class="fa fa-phone text-info"></i>+92 300123456</h5></a></li>
                        <li class="nav-link "><a class="nav-item  text-light" href="#"><h5>
                          <i class="fa fa-map-marker text-info"></i> fath mor dik</h5></a></li>
                        <li class="nav-link"><a class="nav-item text-light" href="#">
                          <h5><i class="fa fa-envelope text-info"></i> imdad@gmail.com</h5></a></li>
                        <li class="nav-link"><a class="nav-item text-light" href="#">
                          <h5><i class="fa-brands fa-linkedin text-info"></i> folow us: </h5></a></li>
                        
                      </ul>
                    </div>
                    <div class="col-sm-12 col-lg-3 col-md-4 col-12 footer-card">
                      <h5 class="text-center text-light">social link</h5>
                                            <hr class="bg-danger border">

                      <div class="footer-body">
                        <ul class="social-ul" >

                          <li class="social"><a href="#"><i class="fa-brands fa-facebook"></i></a></li>
                          <li class="social"><a href="#"><i class="fa-brands fa-twitter"></i></a></li>
                           <li class="social"><a href="#"><i class="fa-brands fa-instagram"></i></a></li>
                           <li class="social"><a href="#"><i class="fa-brands fa-linkedin"></i></a></li>
                        </ul>
                      </div>
                    </div>
                  <div class="row">
                  <div class="col-sm-12 m-">
                    <h5 class="text-center bg-dark p-3 text-light">this website is madeby: 
                      <span class="text-info"><a href="">Imkdevloper@gmail.com</a></span></h5>
                  </div>
                </div>
                  </div>
                </div>
              </div>

                      <a href="#" class="btn btn-danger  button ">&uarr; </a>
                  
              <!-- end footer -->
              