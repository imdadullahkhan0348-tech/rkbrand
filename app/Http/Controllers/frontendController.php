<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Session;
class frontendController extends Controller
{
    public function index(){
        $banners=DB::table('banners')
        ->get();
        $categories=DB::table('categories')
        ->get();
        $products=DB::table('products')
        ->where('status',1)
        ->get();
        $posts=DB::table('posts')
        ->get();
        return view('frontend/index',compact('banners','categories','products','posts'));
    }
    public function contact(){
        return view('frontend/contact');
    }

    public function about(){
        $abouts=DB::table('abouts')
        ->get();
        $teams=DB::table('teams')
        ->get();

       
        return view('frontend/about',compact('abouts','teams'));
    }
    public function shop_detail($id){
        $products=DB::table('products')
        ->where('id',$id)
        ->first();
        $images=DB::table('rel_images')
        ->where('product_id',$id)
        ->get();
        $user=DB::table('login')->first();

     

       
        return view('frontend/shop_detail',compact('products','images','user'));
    }
    public function add_to_cart(Request $req){

        if (!session()->has('rklogin')) {
            // login nahi hai to login page par bhejna
            return redirect('login')
                ->with('error', 'Please login first with us');
                // ->withInput(['redirect' => url()->previous()]);
        }

        if($req->size ==""){
            return back()->with('size','please select the size');
        }
        // dd($req->all());
        $products=DB::table('products')->where('id',$req->product_id)->first();
        $userid = session('rklogin')->id;
        // dd($userid);
        // $user=DB::table('login')->where('id',$req->user_id)->first();
            // $userid=$user->id;
     
        $unique=$products->id .'-'.$req->size;
        if($products){
            $cartitem=\Cart::Session($userid)->get($unique);
            // dd($cartitem);
            if($cartitem){
                \Cart::update($unique, array(
                    'quantity'=>$req->qty,
                )); 
            }
            else{
                $ad=\Cart::Session($userid)->add(
                    [
                    'id'=>$unique,
                    'name'=>$products->name,
                    'price'=>($products->price - $products->discount),
                    'quantity'=>$req->qty,
                    'attributes'=>array(
                        'size'=>$req->size,
                        'discount'=>$products->discount,
                        'image'=>$products->image,
                    )
                    ]
                );
                // dd($ad);
            }

            return redirect('fronted/cart')->with('item','the cart item successfully added');
        }
    }
    public function cart(){
                if (!session()->has('rklogin')) {
            return redirect('login')->with('error', 'Please login first!');
                }
        // dd('indx');
        return view('frontend/cart');
    }
    public function remove($id){
        
       $userid = session('rklogin')->id;
        \Cart::Session($userid)->remove($id);
        return back()->with('removeitem', 'the cart item is removed!');
    }
    public function shop(){
        $products=DB::table('products')
        ->where('status',1)
        ->get();
        return view('frontend/shop',compact('products'));
    }
    public function checkout(){
        return view('frontend/checkout');
    }
    public function check(Request $req){
        // dd($req->all());
        $ad=  $req->validate([
        'name' => 'required|string|max:100',
        'email' => 'required|email',
        'address' => 'required|string|max:255',
        'city' => 'required|string',
        'Country' => 'required|string',
        'zipcode' => 'required|numeric',
    ]);
        $userid=Session('rklogin')->id;
        
        $order=[
            'user_id'=>$userid,
            'name'=>$req->name,
            'email'=>$req->email,
            'address'=>$req->address,
            'address2'=>$req->address2,
            'country'=>$req->Country,
            'city'=>$req->city,
            'zipcode'=>$req->zipcode,
            'total'=>\Cart::session($userid)->getTotal(),
        ];
        // dd($order);

        $orderid= DB::table('orders')->insertGetid($order);
        foreach(\Cart::Session($userid)->getContent() as $item){
            // dd($item->id);
            $order_det=[
                'order_id'=>$orderid,
                'user_id'=>$userid,
                'name'=>$item->name,
                'price'=>$item->price,
                'product_id'=>$item->id,
                'discount'=>$item->attributes->discount,
                'size'=>$item->attributes->size,
            ];
            DB::table('order_details')->insert($order_det);
        }
 \Cart::session($userid)->clear();
        return redirect('fronted/index')->with('check','you have successfully get order');

    }
    
    public function add_to_wish($id){
        // dd($id);
        if(!session()->has('rklogin')){
            return redirect('login')->with('whish','Please login user first');
        }
        
        $product_id=$id;
        $userid=Session('rklogin')->id;
         $exists = DB::table('wish')
        ->where('user_id', $userid)
        ->where('product_id', $product_id)
        ->exists();

    if(!$exists){
        DB::table('wish')->insert([
            'user_id' => $userid,
            'product_id' => $product_id,
        ]);
    }
 return redirect('fronted/wishlist')->with('success','Product added to wishlist');        
    }
    public function removewish($id){
        $user_id=session('rklogin')->id;
        // dd($product_id);
        DB::table('wish')->where('user_id', $user_id)->where('product_id',$id)->delete();
        return back()->with('wish','remove item form wishlist successfully');
    }
    public function whishlist(){
        return view('frontend/whishlist');
    }

    public function comment($id){
        $products=DB::table('products')->where('id',$id)->first();

        $comments=DB::table('comments')->where('product_id',$id)->get();

        return view('frontend/comment',compact('products','comments'));
    }
    public function insertcomment(Request $req){
        if(!session()->has('rklogin')){
            return redirect('login')->with('comment','please login first before comment');
        }
        $user_id=session('rklogin')->id;
        $data=[
            'product_id'=>$req->product_id,
            'name'=>$req->name,
            'email'=>$req->email,
            'message'=>$req->message,
            'user_id'=>$user_id,
        ];
        // dd($data);
        DB::table('comments')->insert($data);
        return back()->with('comment','your comment is submitted');

    } 
    public function deletecomment($id){
        // dd($id);/
        if(!session()->has('rklogin')){
            return redirect('login')->with('cmlogin','please login first your account');
        }
        $user_id=Session('rklogin')->id;
        $comment=DB::table('comments')->where('id',$id)->first();
        // dd($comment);
        if(!$comment){
            return back()->with('notcomment','comment is not found');
        }

        if($comment->user_id !=$user_id){
            return back('error ','only user can delete their own comment');

        }
        DB::table('comments')->where('id',$id)->delete();
        return back()->with('del','your comment is deleted successfully');


    }

    public function category($id){
           
        $category = DB::table('categories')->where('id', $id)->first();
            $products = DB::table('products')->where('category_id', $id)->get();


        // dd($products);
        return view('frontend/category',compact('category','products'));
    }

    public function add_post_comnt($id){
        $post=DB::table('posts')->where('id',$id)->first();
        $comments=DB::table('postcomments')->where('post_id',$id)->get();
        // dd($comment);
        return view('frontend/post_comment',compact('post','comments'));
    }
    public function save_comnt(Request $req){
        // dd($req->all());
        if(!session()->has('rklogin')){
            return redirect('login')->with('comment','please login first for do comment');
        }
        $user_id=Session('rklogin')->id;
        $addcomment=[
            'username'=>$req->username,
            'user_id'=>$user_id,
            'post_id'=>$req->post_id,
            'comment'=>$req->comment,
        ];
        // dd($addcomment);
        DB::table('postcomments')->insert($addcomment);
        return back()->with('postcomment','thanks for your comment');
    }
    public function postdelete($id){
        DB::table('postcomments')->where('id',$id)->delete();
        return back()->with('delete','your comment is deleted');
    }

    public function register()
{
    return view('frontend.register');
}
public function register_insert(Request $req)
{
    $req->validate([
        'name' => 'required|max:100',
        'email' => 'required|email|unique:users,email',
        'phone' => 'required|max:20',
        'password' => 'required|min:6|confirmed',
    ]);

    User::create([
        'name' => $req->name,
        'email' => $req->email,
        'phone' => $req->phone,
        'password' => Hash::make($req->password),
    ]);

    return redirect('login')
            ->with('success','Registration Successful');
}




}