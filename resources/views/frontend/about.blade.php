@extends('frontend/master')
@section('index')   

   <!-- about us area -->
        <section >

    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12 col-lg-12 col-md-12 ">
                <h2 class="text-center mt-1">About Us</h2>
            </div>
        </div>
        <div class="row">
        <div class="col-sm-12 col-12 col-lg-12 col-md-12 about">
            <h5 class="text-center text-light "><span><a class="text-warning" href="">Home</a></span><span> /about</span></h5>
        </div>
        </div>
        <div class="row m-2">
            @foreach($abouts as $about)
            <div class="col-sm-12 col-lg-6 col-md-6 col-12">
                <h5 class="about-heading">
                    {{$about->title}}
                </h5>
                <p class="about-p">
                    {{$about->description}}
                </p>
            </div>
            <div class="col-sm-12 col-lg-6 col-md-6 col-12">
                <img src="{{url('public/admin/about/',$about->image)}}"  class="img-fluid" alt="">
            </div>
            @endforeach
        </div>
        <div class="row">
            <div class="col-sm-12 col-lg-12 col-md-12 col-12 ">
                <h2 class="text-center text-light mt-1 bg-info">Meet our team</h2>
            </div>
        </div>
        <div class="row d-flex justify-content-around">
            @foreach($teams as $team)
            <div class="col-sm-12 col-md-6 col-lg-3">
                        
            <img src="{{url('public/admin/team/',$team->image)}}" class="img-fluid" alt="">
                      
                <h4 class="">{{$team->name}}</h4>
                <p><b>{{$team->profession}}</b></p>
            </div>
            @endforeach
        </div>
    </div>
     </section>
    @endsection
    
