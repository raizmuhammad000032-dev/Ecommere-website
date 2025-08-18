<?php

namespace App\Http\Controllers;
use DB;
use Illuminate\Cache\RedisTaggedCache;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    public function list(){
        // dd('team');
        $ourteams =DB::table('ourteam')->get();
        return view('admin/ourteam/list' ,compact('ourteams'));
    }

    public function create(){
        return view('admin/ourteam/create');
    }

    public function insert(Request $req ){
        $image="";
        if($req->has('file')){
            $file=$req->file('file');
            $image =$file->getClientOriginalName();
            $file->move('public/admin/ourteampic/' ,$image);
        }

        $ourteam=[
            'description'=>$req->description,
            'image'=>$image,
        ];
        DB::table('ourteam')->insert($ourteam);
        return redirect('admin/ourteam/list');
    }

    public function  delete($id) {
        $ourtm=DB::table('ourteam')->where('id', $id)->first();
        $path= public_path('') . '/admin/ourteampic/' . $ourtm->image;
        if(file_exists($path) && is_file($path)){
            unlink($path);

        }
        DB::table('ourteam')->where('id', $id)->delete();
        return back();
    }

    public function edite($id){
        $ourdata=DB::table('ourteam')->where('id', $id)->first();
        return view('admin/ourteam/edite',compact('ourdata'));
    }

    public function update(Request $req, $id){
        $image="";
        if($req->has('file')){
            $file=$req->file('file');
            $image= $file->getClientOriginalName();
            $file->move('public/admin/ourteampic/' ,$image);
        }
        else{
            $image =$req->old_file;
        }
        $teamdata=[
            'description'=>$req->description,
            'image'=>$image,
        ];
        DB::table('ourteam')->where('id', $id)->update($teamdata);
        return redirect('admin/ourteam/list');
    }
}
