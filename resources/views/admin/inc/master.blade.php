<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    @include('admin/inc/link')
</head>
<body>
    <div class="container-fluid">
        <nav class="navbar-dash">
            <div class="logo"><h2><a href="{{url('fronted/index')}}" class="text-dark">
            <span class="text-warning ">R.k</span> BRand</a></h2></div>
             <div class="search-bar">
             <form action="{{url('admin/inc/search')}}" method="GET" class="mb-3">
                <input type="text" name="query"
                 class="form-control" placeholder="Search posts...">
             </form>
            </div>
        <div class="profile">
                     
                <a href="{{url('admin/inc/profile')}}"> 
                    <img src="{{url('public/assets/image/prfile.jpg')}}" alt="User Profile">
                </a>
                <a href="{{url('admin/inc/profile')}} " class="text-decoration-none"><span class="text-dark">IMK 
                </span></a>
            </div>
    </nav>
        <div class="row">
            <div class="col-sm-12">

                @yield('content')
                
            </div>
            
        </div>
      
    </div>
</body>
</html>