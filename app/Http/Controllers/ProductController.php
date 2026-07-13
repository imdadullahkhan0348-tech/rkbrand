<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
class ProductController extends Controller
{
    public function index(){
        $products=DB::table('products')->orderby('id','desc')->get();
        $rels=DB::table('rel_images')->get();
        return view('admin/product/index',compact('products','rels'));
    }
    public function create(){
        return view('admin/product/form');
    }
    public function insert(Request $req){
        // dd($req->all());
        $image="";
        if($req->has('image')){
            $file=$req->file('image');
            $image=$file->getClientOriginalName();
            $file->move("public/admin/product/",$image);
        }
        $data=[
            'category_id'=>$req->category_id,
            'name'=>$req->name,
            'price'=>$req->price,
            'discount'=>$req->discount,
            'color'=>$req->color,
            'description'=>$req->description,
            'image'=>$image,
        ];
        $product_id=DB::table('products')->insertGetId($data);
        // dd($product_id);
        $rel_images=$req->file('related_image');
        if($req->has('related_image')){
            foreach($rel_images as $rel_image){
                $image_name=$rel_image->getClientOriginalName();
                $rel_image->move("public/admin/product/multy_image",$image_name);
                $d2=[
                    'product_id'=>$product_id,
                    'image'=>$image_name,
                ];
                DB::table('rel_images')->insert($d2);
            }
        }
       
     return redirect('admin/product/index');

    }
    public function edit($id){
        $edit=DB::table('products')->where('id',$id)->first();
        // dd($edit);
        return view('admin/product/edit',compact('edit'));

    }
    public function update(Request $req, $id){
        $image="";
        $path="public/admin/product/";
        $prodimage=DB::table('products')->where('id',$id)->first();
        if($req->has('image')){
            $file=$req->file('image');
            $image=$file->getClientOriginalName();
            if($prodimage->image && file_exists($path . $prodimage->image)){
                unlink($path . $prodimage->image);
            }
            $file->move($path ,$image);
        }
        else{
            $image=$req->old_image;
        }
        $upload=[
            'name'=>$req->name,
            'price'=>$req->price,
            'discount'=>$req->discount,
             'color'=>$req->color,
            'description'=>$req->description,
            'image'=>$image,
        ];
        DB::table('products')->where('id',$id)->update($upload);
        return redirect('admin/product/index');
    }
    public function delete($id){
        $related_images=DB::table('rel_images')->where('product_id' ,$id)->get();
        if($related_images){
            foreach($related_images as $related_image){
                $path_related=public_path("admin/product/multy_image/". $related_image->image);
                if(file_exists($path_related) && is_file($path_related)){
                    unlink($path_related);
                }
                $delrel=DB::table('rel_images')->where('id',$related_image->id)->delete();
                
            }
            $image=DB::table('products')->where('id',$id)->pluck('image')->first();
            $path=public_path("admin/product/".$image);
            if(file_exists($path) && is_file($path)){
                unlink($path);
            }
            DB::table('products')->where('id',$id)->delete();
            return back();
        }
    }
    public function status($id){
        $status=$_GET['status'] ?? 0;
        $check=DB::table('products')->where('id',$id)->update(['status'=>$status]);
        return back()->with('status','the status is changed');
    }
    public function detail($id){
        $details=DB::table('products')->where('id',$id)->first();
        $moreimage=DB::table('rel_images')->where('product_id',$id)->get();
        return view('admin/product/detail',compact('details','moreimage'));
    }

}
