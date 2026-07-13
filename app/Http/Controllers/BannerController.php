<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
Use DB;
class BannerController extends Controller
{

    public function index(){
        $banners=DB::table('banners')->get();
        return view('admin/banner/index',compact('banners'));
    }
    public function create(){
        // dd('insec');
        return view('admin.banner.create');
    }
    public function insert(Request $req){
        // dd($req->all());
        $banner_image="";
        if($req->has('image')){
            $file=$req->file('image');
            $banner_image = $file->getClientOriginalName();
            // $path="public/labour/";
            
            $file->move("public/admin/banner/",$banner_image);
        }
        $data=[
            'title'=>$req->title,
            'description'=>$req->description,
            'image'=>$banner_image,
        ];
      $d =  DB::table('banners')->insert($data);
        
        return redirect('admin/banner/index')->with('insert','insert data successfully');
    }
    public function edit($id){
        $edit=DB::table('banners')->where('id',$id)->first();
        // dd($edit);
        return view('admin.banner.edit',compact('edit'));
    }
    public function update(Request $req ,$id){
        $image="";
           $path="public/admin/banner/";
           $banner=DB::table('banners')->where('id',$id)->first();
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
        DB::table('banners')->where('id',$id)->update($data);
        return redirect('admin/banner/index')->with('update','update data successfully');
    }

//     public function update(Request $req, $id)
// {
//     $image = "";
//     $path = "public/admin/banner/";

//     // Get the current banner data (including old image)
//     $banner = DB::table('banners')->where('id', $id)->first();

//     if ($req->hasFile('image')) {
//         $file = $req->file('image');
//         $image = $file->getClientOriginalName();

//         // ✅ Delete old image if it exists
//         if ($banner->image && file_exists($path . $banner->image)) {
//             unlink($path . $banner->image);
//         }

//         // ✅ Move new image
//         $file->move($path, $image);
//     } else {
//         // ✅ If no new image uploaded, keep the old one
//         $image = $req->previs_image;
//     }

//     // ✅ Prepare updated data
//     $data = [
//         'title' => $req->title,
//         'description' => $req->description,
//         'image' => $image,
//     ];

//     // ✅ Update the record
//     DB::table('banners')->where('id', $id)->update($data);

//     // ✅ Redirect with success message
//     return redirect('admin/banner/index')->with('update', 'Data updated successfully');
// }
    public function delete($id){
        $image=DB::table('banners')->where('id',$id)->pluck('image')->first();
        // dd($image);
        if(isset($image) && $image !=""){
            $image_path=public_path('admin/banner/'.$image);
            // dd($image_path);
            if(file_exists($image_path)){
                unlink($image_path);
            }
        }

       DB::table('banners')->where('id',$id)->delete();
      return back()->with('delete','delete successfully');
    }

    public function status($id){
        // dd($id);
        $status=$_GET['status'] ?? 0;
        $check=DB::table('banners')->where('id',$id)->update(['status'=>$status]);
        return back();
    }
    
    public function master(){
        // dd('insec');
        return view('admin.inc.master');
    }
    public function sidbar(){
        // dd('insec');
        return view('admin.inc.sidbar');
    }
}
