<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Session;
class AdminController extends Controller
{
    public function login(){
        return view('frontend/login');
    }
    public function insertlog(Request $req){
        // dd($req->all());
        //  $data=[
        //     'name'=>$req->name,
        //     'password'=>$req->password,
        //     'email'=>$req->email,
        // ];
        // dd($data);
        $login=DB::table('login')->where('email',$req->email)
        ->where('password',$req->password)->first();
        
        // dd($login);
        if(isset($login) && $login->email !=""){
           Session()->put('rklogin', $login);
          return redirect('fronted/index')->with('login', 'User login successfully');


        }else{
            session()->flush();
            return redirect('login')->with('error', 'please Register first');
        }

    }
    public function forgot(){
        session()->flush();
        return redirect('login');
    }
    public function sidbar(){
        return view('admin/inc/sidbar');
    }
    public function dashboard(){
       $products= DB::table('products')->count();
       $active=DB::table('products')->where('status',1)->count();
       $categories=DB::table('categories')->count();
       $popular_cat=DB::table('products')->where('category_id','1')->count();
       $name_cat=DB::table('products')->where('category_id','1')->pluck('name')->first();
       $order=DB::table('orders')->count();
       $order_name=DB::table('orders')->get();
       $order_nae=DB::table('orders')->where('user_id',2)->pluck('name')->first();
    //    dd($order_name);
        return view('admin/inc/dashboard',compact('products','active','categories','popular_cat'
    ,'name_cat','order'));
    }
    public function register(){
        // dd('refister');

        return view('admin/login/form');
    }
    public function userinsert(Request $req){
        // dd($req->all());
       
         DB::table('login')->insert(
             [
            'name'=>$req->name,
            'email'=>$req->email,
            'password'=>$req->password,
            ]
        );
        return redirect('fronted/index')->with('user','Account created! Please login');
        
    }
    public function search(Request $req){
      $query=  $req->input('query');
      $products=DB::table('products')->where('name', 'LIKE', "%$query%")
      ->orwhere('name','LIKE', "%$query%")
      ->orwhere('description', 'LIKE', "%$query%")
      ->orwhere('price', 'LIKE', "%$query%")
      ->get();
      $posts=DB::table('posts')
      ->where('title','Like','%$query%')
      ->orwhere('description','LIKE','%$query%')
      ->get();
      $abouts=DB::table('abouts')
      ->where('title','LIKE',"%$query%")
      ->orwhere('description','LIKE',"%$query%")
      ->get();
      $comments=DB::table('comments')
      ->where('name','LIKE',"%$query%")
      ->orwhere('product_id','LIKE',"%$query%")
      ->orwhere('user_id','LIKE',"%$query%")
      ->get();
      $contacts=DB::table('contacts')
      ->where('name','LIKE',"%$query%")
      ->orwhere('email','LIKE',"%$query%")
      ->orwhere('password','LIKE',"%$query%")
      ->get();
      $orders=DB::table('orders')
      ->where('name','LIKE',"%$query%")
      ->orwhere('email','LIKE',"%$query%")
      ->get();
      $categories=DB::table('categories')
      ->where('name','LIKE',"%$query%")
      ->get();
    //   dd($products);
      return view('admin/inc/search' ,compact('products','query','posts','categories'
    ,'orders','contacts','comments','abouts'));

    }
     public function profile(){
        return view('admin/inc/profile');
     }
     
}
