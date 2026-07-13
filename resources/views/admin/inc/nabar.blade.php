  <section>
        <div class="row">
          <div class="col-sm-12 mt-2">
            <nav class="navbar p-2">
              <div class="logo"><a href="{{url('admin/inc/dashboard')}}" class="text-light"><span class="text-warning">R.K</span>
                  <span>BRANDCLOTHES</span></a></div>
                    <div class="menu-toggle" onclick="toggleMenu()">☰</div>
                      <ul id="nav-links">
                        <li><a href="{{url('fronted/index')}}">Home</a></li>
                        <li><a href="{{url('fronted/about')}}">about us</a></li>
                        <li class="dropdown"><a href="{{url('fronted/shop')}}" class="dropdown-toggle" data-toggle="dropdown">shop</a> 
                          <div class="dropdown-menu shop">
                            <a class="dropdown-item" href="{{url('fronted/shop')}}">shop_detail</a>
                            <a class="dropdown-item" href="{{url('fronted/wishlist')}}">wishlist</a>
                            <a class="dropdown-item" href="{{url('fronted/checkout')}}">checkout</a>
                           </div>
                        </li>
                        <li class="dropdown"><a href="#" class="dropdown-toggle" data-toggle="dropdown">Product</a> 
                          <div class="dropdown-menu shop">
                            <a class="dropdown-item" href="#">Man fassion</a>
                            <a class="dropdown-item" href="#">woman fashion</a>
                            <a class="dropdown-item" href="#">baby fashion</a>
                          </div>
                        </li>
                        <li><a href="{{url('fronted/contact')}}">contact</a></li>
                        <div class="attr-nav">
                    <ul>
                        <li class="side-menu"><a href="#">
						             <i class="fa fa-shopping-bag"></i>
                        @php 
                          $all= \Cart::getContent(1);

                          
                        @endphp

                            <span class="badge text-dark">{{$all->count() ?? 0}}</span>	</a></li>
                     </ul>
                </div>                      
                  <li class="dropdown"><a href="#" class="dropdown-toggle" data-toggle="dropdown">Sign In</a> 
                          <div class="dropdown-menu shop">
                            <a class="dropdown-item" href="{{url('register')}}">Sign In</a>
                            <a class="dropdown-item" href="{{url('forgot')}}">Signout</a>
                          </div>
                        </li>                 
                      </ul>
                    </nav>
                  </div>
                </div>
    </section>