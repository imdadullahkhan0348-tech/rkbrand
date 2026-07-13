<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
class CategoryController extends Controller
{
    public function index(){
        $categorys=DB::table('categories')->orderby('id','desc')->get();
        return view('admin.category.index',compact('categorys'));
    }
    public function create(){
        // dd('cat');
        return view('admin.category.create');
    }
    public function insert(Request $req){
        $image="";
        if($req->has('image')){
            $file=$req->file('image');
            $image=$file->getClientOriginalName();
            $file->move("public/admin/category/",$image);
        }
        // dd($image);
        $cat=[
            'name'=>$req->name,
            'image'=>$image,
        ];
        // dd($cat);
        DB::table('categories')->insert($cat);
        return redirect('admin/category/')->with('insert','The data is inserted successfully');
        
    }
    public function edit($id){
        $edit=DB::table('categories')->where('id',$id)->first();
        return view('admin/category/edit', compact('edit'));
    }
    public function update(Request $req, $id){
        $image="";
         $path="public/admin/category/";
           $cat=DB::table('categories')->where('id',$id)->first();
        //    dd($banner);
        if($req->has('image')){
        $file=$req->file('image');
        $image=$file->getClientOriginalName();
    //     // dd($image);
         if ($cat->image && file_exists($path . $cat->image)) {
            unlink($path . $cat->image);
        }
         $file->move($path, $image);
         } else {
        // ✅ If no new image uploaded, keep the old one
        $image = $req->old_image;
         }
        $data=[
            'name'=>$req->name,
            'image'=>$image,
            'created_at'=>$req->created_at,
        ];
        DB::table('categories')->where('id',$id)->update($data);
        return redirect('admin/category/')->with('update','the data is update succssfully');
    }
    public function delete($id){
        $image=DB::table('categories')->where('id',$id)->pluck('image')->first();
        // dd($image);
        if(isset($image) && $image !=""){
            $image_path=public_path("admin/category/".$image);
            if(file_exists($image_path)){
                unlink($image_path);
            }
        }
        DB::table('categories')->where('id',$id)->delete();
        return back()->with('delete','The data is delete successfully');
    }
}
