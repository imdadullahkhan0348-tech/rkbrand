<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
class OrderController extends Controller
{
  public function order(){
    $orders=DB::table('orders')->get();
    // dd($order);
    return view('admin/order/index',compact('orders'));
  }  
  public function view($id){
   $order= DB::table('orders')->where('id',$id)->first();
   $details= DB::table('order_details')->where('order_id',$id)->get();
    return view('admin/order/view',compact('order','details'));
  }
  public function update(Request $req, $id) {
    $req->validate([ 'status' => 'required|string', ]);
     DB::table('orders')->where('id', $id)
     ->update([ 'status' => $req->status]);
     return redirect()->back()->with('success', 'Order status updated successfully!');
    }
  } 

