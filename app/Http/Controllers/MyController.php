<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use DB;

class MyController extends Controller
{
    public function users1(){
        
        // $users = DB::table('users')->get();
       $users= DB::table('users')->get();
        return view('two',compact('users'));
    }
    public function list(){
        
        // $users = DB::table('users')->get();
       $users= DB::table('users')->get();
        return view('user.list',compact('users'));
    }

    public function add(){
        // dd('create');
        return view('user.create');
    }

    //insert query for user record
    public function insert(Request $req){
        // dd($req->all());
        $image="";
        if($req->has('file')){
            $file = $req->file('file');
            $image= $file->getClientOriginalName();
            // dd($image);
            $file->move('public/user/',$image);
        }
        $row=[
            'name'=>$req->name,
            'email'=>$req->email,
            'phone'=>$req->phone,
            'image'=>$image,
        ];
        // dd($row);
        DB::table('users')->insert($row);
        return redirect('user/list');

    }
    // delete query start here 
    public function delete($id){
        DB::table('users')->where('id',$id)->delete();
        return back();
    }
    // edite start here 
    public function edite($id){
        // dd($id);
        $user = DB::table('users')->where('id',$id)->first();
        // dd($user);
        return view('user.edite',compact('user'));
    }
    public function update(Request $req, $id){
        // dd($req->all());
        $image="";
        if($req->has('file')){
            $file= $req->file('file');
            $image= $file->getClientOriginalName();
            $file->move('public/user/',$image);
        }
        $data=[
            'name'=>$req->name,
            'email'=>$req->email,
            'phone'=>$req->phone,
            'image'=> $image,
        ];
        DB::table('users')->where('id',$req->$id)->update($data);
        // dd($data);
        return redirect('user/list')->with('update','updated successfuly');

    }
}
