@extends('frontend/master')
@section('index')
@if(Session::has('comment'))
<div class="alert alert-success">{{Session()->get('comment')}}</div>
@endif
@if(Session::has('notcomment'))
<div class="alert alert-warning">{{Session()->get('notcomment')}}</div>
@endif
@if(Session::has('error'))
<div class="alert alert-info">{{Session()->get('error')}}</div>
@endif
    <section >

  <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12 m ">
                <h2 class="text-center mt-1">Comment</h2>
            </div>
        </div>
        <div class="row">
         <div class="col-sm-12 about">
            <h5 class="text-center text-light ">
              <span><a class="text-warning" href="">Home</a></span><span> /Comment</span>
            </h5>
         </div>
        </div>
        </div>
    </div>
    <div class="container mt-3">
        <div class="row">
            <div class="col-sm-4">
                <img src="{{url('public/admin/product/',$products->image)}}" width="400" class="img-fluid" alt="">
            </div>
            <div class="col-sm-8">
              <div class="row">
                <div class="col-sm-6">
                  <h3>{{$products->name}}</h3>

                </div>
                <div class="col-sm-6">
                  <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#myModal">
                   add comment</button>
                </div>
               
              </div>
              @foreach($comments as $comment)
              <p>userid: {{$comment->user_id}}</p>
              <p>userid: {{$comment->product_id}}</p>
                <h5>  {{$comment->name}}</h5>
                <h5> {{$comment->email}}</h5>
                <h5> {{$comment->message}}</h5>

                @if(session('rklogin') && session('rklogin')->id == $comment->user_id)
                <!-- it mean if sesion is ok and in session the user_id is equal to comment user_id -->
                <a href="{{url('fronted/deletecomment',$comment->id)}}"
                class="btn btn-danger btn-sm"
                onclick=" return confirm ('are you sure want to delete this comment')"
                >
                <i class="fa fa-trash"></i>
                </a> 
      @endif
                @endforeach
            </div>
        </div>
    </div>
    <div class="modal" id="myModal">
  <div class="modal-dialog">
    <div class="modal-content">

      <!-- Modal Header -->
      <div class="modal-header">
        <h4 class="modal-title">add your comment</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>

      <!-- Modal body -->
      <div class="modal-body">
         <form id="comment" action="{{url('fronted/add_comment')}}" method="post" enctype="multipart/form-data">
                           @csrf
                           <div class="row">
                             <div class="col-md-12 col-sm-12">
                               <fieldset>
                                <div class="form-group">
                                    <input type="hidden" value="{{$products->id}}" name="product_id">
                                     <input name="name" type="text" id="name" placeholder="Your name" 
                                        class="form-control">

                                </div>
                               </fieldset>
                             </div>
                             <div class="col-md-12 col-sm-12">
                               <fieldset>
                                  <div class="form-group">
                                 <input name="email" type="text" id="email"
                                  placeholder="Your email" class="form-control">
                                  </div>
                               </fieldset>
                             </div>
                            
                             <div class="col-lg-12 col-sm-12">
                               <fieldset>
                                  <div class="form-group">
                                 <textarea name="message" rows="3" id="message"
                                  placeholder="Type your comment" class="form-control"></textarea>
                                  </div>
                               </fieldset>
                                 </div>
                              
                             <div class="col-lg-12">
                               <fieldset>
                                 <div class="form-group">
                                 <button type="submit" id="form-submit" class="btn btn-danger">Submit</button>
                                   </div>
                               </fieldset>
                             </div>
                           </div>
                         </form>
      </div>

      <!-- Modal footer -->
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
      </div>

    </div>
  </div>
</div>
 </section>
@endsection