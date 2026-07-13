<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
Use DB;
class TeamController extends Controller
{
    public function index(){
        $teams=DB::table('teams')->get();
        return view('admin/team/index',compact('teams'));
    }
    public function create(){
        // dd('insec');
        return view('admin.team.create');
    }
    public function insert(Request $req){
        // dd($req->all());
        $image="";
        if($req->has('image')){
            $file=$req->file('image');
            $image = $file->getClientOriginalName();
            // $path="public/labour/";
            
            $file->move("public/admin/team/",$image);
        }
        $data=[
            'name'=>$req->name,
            'profession'=>$req->proffession,
            'image'=>$image,
        ];
      $d =  DB::table('teams')->insert($data);
        
        return redirect('admin/team/index')->with('insert','insert data successfully');
    }
    public function edit($id){
        $edit=DB::table('teams')->where('id',$id)->first();
        // dd($edit);
        return view('admin.team.edit',compact('edit'));
    }
    public function update(Request $req ,$id){
        $image="";
        $path="public/admin/team/";
        $team=DB::table('teams')->where('id',$id)->first();
        if($req->has('image')){
            $file=$req->file('image');
            $image=$file->getClientOriginalName();
            if($team->image && file_exists($path . $team->image)){
                unlink($path .$team->image);
            }
            $file->move($path ,$image);
        }else{
            $image=$req->old_image;
        }
        $data=[
            'name'=>$req->name,
            'profession'=>$req->proffession,
            'image'=>$image,
        ];
        DB::table('teams')->where('id',$id)->update($data);
        return redirect('admin/team/index')->with('update','the data is update successfully');
          
    }

//   
    public function delete($id){
        $image=DB::table('teams')->where('id',$id)->pluck('image')->first();
        // dd($image);
        if(isset($image) && $image !=""){
            $image_path=public_path('admin/team/'.$image);
            // dd($image_path);
            if(file_exists($image_path)){
                unlink($image_path);
            }
        }

       DB::table('teams')->where('id',$id)->delete();
      return back()->with('delete','delete successfully');
    }

    
}
