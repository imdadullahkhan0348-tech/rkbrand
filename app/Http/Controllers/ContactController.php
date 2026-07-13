<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
class ContactController extends Controller
{
    public function insert(Request $req){
    //  dd($req->all());
    DB::table('contacts')->insert(
        [
            'name'=>$req->name,
            'email'=>$req->email,
            'password'=>$req->Password,
            'message'=>$req->message,
        ]
        );
        return back()->with('message','your message is successfully inserted');
    }

    public function index(){
        $contacts=DB::table('contacts')->get();
        return view('admin/contact/index',compact('contacts'));
    }
    public function edit($id){
        $edit=DB::table('contacts')->where('id',$id)->first();
        return view('admin/contact/edit',compact('edit'));

    }
    public function update( Request $req ,$id){
        DB::table('contacts')->where('id',$id)->update(
            [
                'name'=>$req->name,
                'email'=>$req->email,
                'password'=>$req->Password,
                'message'=>$req->message,
            ]
            );
            return redirect('admin/contact/index')->with('update','the data is updated');

    }
    public function delete($id){
        DB::table('contacts')->where('id',$id)->delete();
        return back()->with('delete','the data is deleted');
    }
}
