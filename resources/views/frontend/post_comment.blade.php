@extends('frontend/master')
@section('index')
@if(Session::has('postcomment'))
<div class="alert alert-success"> {{Session()->get('postcomment')}} </div>
@endif

    <section>

  <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12 m ">
                <h2 class="text-center mt-1">post comment</h2>
            </div>
        </div>
        <div class="row">
         <div class="col-sm-12 about">
            <h5 class="text-center text-light ">
              <span><a class="text-warning" href="">Home</a></span><span> /post comment</span>
            </h5>
         </div>
        </div>
        </div>
        <div class="row mt-3">
            <div class="col-sm-12 col-lg-5 col-md-5">
                <img src="{{url('public/admin/post/',$post->image)}}" class="img-fluid" alt="">
            </div>
            <div class="col-sm-12 col-lg-7 col-md-7">
                <h3 class="text-warning">{{$post->title}}</h3>
                <p>{{$post->description}}</p>
                <hr>
               <form action="{{url('fronted/save_comment')}}" method="post">
                @csrf
                 <label for="" class="mt-1">name</label>
                <input type="hidden"  name="post_id"  class="form-control" id="" value="{{$post->id}}">
                <input type="text" name="username"  class="form-control" id="">
                <label for="" class="mt-1">comment</label>
                <input type="text" name="comment" placeholder="add comment" class="form-control" id="">
                <button class="btn btn-info mt-2" type="submit">Comment</button>
               </form>
              
            </div>


        </div>
        <div class="row">
            <div class="col-sm-6 bg- offset-5">
                @if(Session::has('delete'))
             <div class="alert alert-danger"> {{Session()->get('delete')}} </div>
              @endif
                <h3 class="text-warning">Your comment</h3>
                
                 @foreach($comments as $comment)
                 @if($comment)
               <p><b>Name</b>: {{$comment->username}}</p>
               <p>{{$comment->comment}}</p>
               <a href="{{url('fronted/postdelete',$comment->id)}}"
                onclick="return confirm('you want to delete your comment')">
                <i class="fa fa-trash"></i></a>
               <hr>
               @else()
               <div class="alert alert-info">No comment is present!</div>
               @endif
               @endforeach
            </div>
        </div>
    </div>
     </section>
    

@endsection