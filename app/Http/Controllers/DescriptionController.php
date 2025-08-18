<?php

namespace App\Http\Controllers;
use DB;
use Illuminate\Cache\RedisTaggedCache;
use Illuminate\Http\Request;

class DescriptionController extends Controller
{
    public function create(){
        return view('admin/aboutdescription/create');
    }

    public function list(){
        // dd('desc   aboutdescription');
        $about=DB::table('aboutdescription')->get();
        return view('admin/aboutdescription/list', compact('about'));
    }

    public function insert(Request $req)  {
        $title=[
            'title'=>$req->title,
            'description'=>$req->description,
        ];
        DB::table('aboutdescription')->insert($title);
        // dd('insertedd');
        return redirect('admin/aboutdescription/list');
    }

    public function edite($id){
        $description=DB::table('aboutdescription')->where('id', $id)->first();
        return view('admin/aboutdescription/edite', compact('description'));
    }

    public function update(Request $req, $id){
        $title=[
            'title'=>$req->title,
            'description'=>$req->description,
        ];
        DB::table('aboutdescription')->where('id', $id)->update($title);
        return redirect('admin/aboutdescription/list');
    }

    public function delete($id){
        DB::table('aboutdescription')->where('id', $id)->delete();
        return back();
    }
}
