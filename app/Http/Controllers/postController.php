<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
Use DB;
class postController extends Controller
{

    public function index(){
        $posts=DB::table('posts')->get();
        return view('admin/post/index',compact('posts'));
    }
    public function create(){
        // dd('insec');
        return view('admin.post.create');
    }
    public function insert(Request $req){
        // dd($req->all());
        $post_image="";
        if($req->has('image')){
            $file=$req->file('image');
            $post_image = $file->getClientOriginalName();
            // $path="public/labour/";
            
            $file->move("public/admin/post/",$post_image);
        }
        $data=[
            'title'=>$req->title,
            'description'=>$req->description,
            'image'=>$post_image,
        ];
      $d =  DB::table('posts')->insert($data);
        
        return redirect('admin/post/index')->with('insert','insert data successfully');
    }
    public function edit($id){
        $edit=DB::table('posts')->where('id',$id)->first();
        // dd($edit);
        return view('admin.post.edit',compact('edit'));
    }
    public function update(Request $req ,$id){
        $image="";
           $path="public/admin/post/";
           $post=DB::table('posts')->where('id',$id)->first();
        //    dd($banner);
        if($req->has('image')){
        $file=$req->file('image');
        $image=$file->getClientOriginalName();
    //     // dd($image);
         if ($post->image && file_exists($path . $post->image)) {
            unlink($path . $post->image);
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
        DB::table('posts')->where('id',$id)->update($data);
        return redirect('admin/post/index')->with('update','update data successfully');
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
        $image=DB::table('posts')->where('id',$id)->pluck('image')->first();
        // dd($image);
        if(isset($image) && $image !=""){
            $image_path=public_path('admin/post/'.$image);
            // dd($image_path);
            if(file_exists($image_path)){
                unlink($image_path);
            }
        }

       DB::table('posts')->where('id',$id)->delete();
      return back()->with('delete','delete successfully');
    }
}
