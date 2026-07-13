<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
Use DB;
class AboutController extends Controller
{
    public function index(){
        $abouts=DB::table('abouts')->get();
        return view('admin/about/index',compact('abouts'));
    }
    public function create(){
        // dd('insec');
        return view('admin.about.create');
    }
    public function insert(Request $req){
        // dd($req->all());
        $banner_image="";
        if($req->has('image')){
            $file=$req->file('image');
            $banner_image = $file->getClientOriginalName();
            // $path="public/labour/";
            
            $file->move("public/admin/about/",$banner_image);
        }
        $data=[
            'title'=>$req->title,
            'description'=>$req->description,
            'image'=>$banner_image,
        ];
      $d =  DB::table('abouts')->insert($data);
        
        return redirect('admin/about/index')->with('insert','insert data successfully');
    }
    public function edit($id){
        $edit=DB::table('abouts')->where('id',$id)->first();
        // dd($edit);
        return view('admin.about.edit',compact('edit'));
    }
    public function update(Request $req ,$id){
        $image="";
           $path="public/admin/about/";
           $banner=DB::table('abouts')->where('id',$id)->first();
        //    dd($banner);
        if($req->has('image')){
        $file=$req->file('image');
        $image=$file->getClientOriginalName();
    //     // dd($image);
         if ($banner->image && file_exists($path . $banner->image)) {
            unlink($path . $banner->image);
        }
         $file->move($path, $image);
         } else {
        // ✅ If no new image uploaded, keep the old one
        $image = $req->previs_image;
         }
    //     $path="public/admin/banner/";
    //     // dd($path);
    //     $file->move($path,$image);
    //     }else{
    //         $image = $req->previs_image;
    //     }
        $data=[

            'title'=>$req->title,
            'description'=>$req->description,
            'image'=>$image,

        ];
        DB::table('abouts')->where('id',$id)->update($data);
        return redirect('admin/about/index')->with('update','update data successfully');
    }

//   
    public function delete($id){
        $image=DB::table('abouts')->where('id',$id)->pluck('image')->first();
        // dd($image);
        if(isset($image) && $image !=""){
            $image_path=public_path('admin/about/'.$image);
            // dd($image_path);
            if(file_exists($image_path)){
                unlink($image_path);
            }
        }

       DB::table('abouts')->where('id',$id)->delete();
      return back()->with('delete','delete successfully');
    }

    
}
