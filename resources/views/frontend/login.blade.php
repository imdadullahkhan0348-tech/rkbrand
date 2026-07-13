
<head>
    <link rel="stylesheet" href="{{url('public/assets/customcss/login.min.css')}}">
    <link rel="stylesheet" href="{{url('public/assets/css/fontawesome.css')}}">
    <link rel="stylesheet" href="{{url('public/assets/css/bootstrap.min.css')}}">
</head>
<body class="loginbody">
    <div class="container-fluid">
        <div class="wrapper">
            <div class="login_box">
                <div class="login-header">
                    <span>Login</span>
                </div>
                @if(Session::has('login'))
                <div class="alert alert-primary text-dark">{{Session()->get('login')}}</div>
                @endif
                @if(Session::has('error'))
                <div class="alert alert-danger text-dark">{{Session()->get('error')}}</div>
                @endif
                <form action="{{url('insertlogin')}}" method="post">
                    @csrf
                <div class="input_box">
                    <input type="email"  name="email" id="user" class="input-field" required>
                    <label for="user" class="label">email</label>
                    <i class="fa fa-user icon"></i>
                </div>
                <div class="input_box">
                    <input type="password" name="password" id="pass" class="input-field" required>
                    <label for="pass" class="label">password</label>
                    <i class="fa fa-lock icon"></i>
                </div>
                <div class="remember-forgot">
                    <div class="remember-me">
                        <input type="checkbox" id="remember" name="" id="">
                        <label for="remember" class="text-light" >remember</label>
                    </div>
                    <div class="forgot">
                        <a href="#" class="text-light"> Forgot password</a>
                    </div>
    
                </div>
                <div class="input_box">
                    <input type="submit"  class="input-submit" value="Login" id="">
                </div>
                <div class="register">
                    <span class="text-light">Don't have an account ? <a href="{{url('register')}}">register</a></span>
                </div>
            </div>
            </form>
        </div>

    </div>
</body>
