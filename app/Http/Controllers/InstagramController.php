<?php

namespace App\Http\Controllers;
use DB;
use Illuminate\Http\Request;

class InstagramController extends Controller
{
    public function list(){
        // dd('instagram list');
        $insta =DB::table('instagrams_images')->get();
        return view('admin/instagram/list', compact('insta'));
    }

    public function create(){
        return view('admin/instagram/create');
    }

    public function insert(Request $req){
        $image="";
        if($req->has('file')){
            $file= $req->file('file');
            $image=$file->getClientOriginalName();
            $file->move('public/admin/instagrampic/',$image);
        }
        $instagram=[
            'image'=>$image,
        ];
        DB::table('instagrams_images')->insert($instagram);
        return redirect('admin/instagram/list');
    }

    public function delete($id){
        $instagrams =DB::table('instagrams_images')->where('id', $id)->first();
        $path = public_path('') .'/admin/instagrampic/' .$instagrams->image;
        if(file_exists($path) && is_file($path)){
            unlink($path);

        }
        DB::table('instagrams_images')->where('id',$id)->delete();
        return back();
    }

    public function edite($id){
        $instagramsdata =DB::table('instagrams_images')->where('id', $id)->first();
        return view('admin/instagram/edite' , compact('instagramsdata'));
    }

    public function update(Request $req, $id) {
        $image="";
        if($req->has('file')){
            $file=$req->file('file');
            $image=$file->getClientOriginalName();
            $file->move('public/admin/instagrampic/', $image);
        }
        else{
            $image =$req->old_file;
        }

        $instagram =[
            'image'=> $image,
        ];
        DB::table('instagrams_images')->where('id', $id)->update($instagram);
        return redirect('admin/instagram/list');
    }
}
