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
        <div class="row">
            <div class="col-sm-12 col-lg-12">
                 @include('admin/inc/nabar')
                 
                 @yield('index')
                 
                 @include('admin/inc/footer')
            </div>
        </div>
    </div> 
</body>
</html>