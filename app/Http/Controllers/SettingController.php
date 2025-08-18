<?php

namespace App\Http\Controllers;
use DB;
use Illuminate\Cache\RedisTaggedCache;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function list(){
        // dd('setting');
        $settings=DB::table('setting')->get();
        return view('admin/setting/list', compact('settings'));
    }

    public function  create(){
        return view('admin/setting/create');
    }

    public function insert(Request $req){
        // dd($req->all());
        $users =DB::table('setting')->where('email', $req->email)->first(); //it is not working for same email data will be not inserted by the same email
        // dd($users);
        if($users){
            return back();
        }

        $image="";
        if($req->has('file')){
            $file = $req->file('file');
            $image = $file->getClientOriginalName();
            $file->move('public/admin/settingpic/', $image);
        }
        $settingdata=[
            'phone'=>$req->phone,
            'address'=>$req->address,
            'location'=>$req->location,
            'email'=>$req->email,
            'description'=>$req->description,
            'image'=>$image,
        ];
        // dd($settingdata);
        DB::table('setting')->insert($settingdata);
        return redirect('admin/setting/list');
    
    }

    public function edite($id){
        // dd($id);
        $settings = DB::table('setting')->where('id', $id)->first();
        return view('admin/setting/edite', compact('settings'));
    }

    public function update(Request $req , $id){
        // dd('update');
        // dd($req->all());
        $image ="";
        if($req->has('file')){
            $file=$req->file('file');
            $image = $file->getClientOriginalName();
            $file->move('public/admin/settingpic/' ,$image);
        }
        else{
            $image= $req->old_file;
        }
        $settingdata=[
            'phone'=>$req->phone,
            'address'=>$req->address,
            'location'=>$req->location,
            'email'=>$req->email,
            'description'=>$req->description,
            'image'=>$image,
        ];
        DB::table('setting')->where('id', $id)->update($settingdata);
        return redirect('admin/setting/list');
    }

    public function delete($id){
        $set = DB::table('setting')->where('id', $id)->first();
        $path = public_path('') . '/admin/settingpic/' . $set->image;
        // dd($path);
        if (file_exists($path) && is_file($path)) {
            unlink($path);
        }
        // dd('delete');
        DB::table('setting')->where('id', $id)->delete();
        // dd('deleted');
        return back()->with('danger', 'user is removed');
    }

}
