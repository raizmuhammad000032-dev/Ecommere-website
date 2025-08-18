<?php

namespace App\Http\Controllers;
use DB;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function list(){
        // dd('about');
        $abouts =DB::table('about_us')->get();
        return view('admin/about/list', compact('abouts'));
    }

    public function create(){
        // dd('create about');
        return view('admin/about/create');
    }

    public function insert(Request $req){
        // dd('insert');
        $image = "";
        if($req->has('file')){
            $file=$req->file('file');
            $image = $file->getClientOriginalName();
            $file->move('public/admin/aboutpic/' ,$image);

        }

        $about=[
            'title'=>$req->title,
            'description'=>$req->description,
            'image'=>$image,
        ];

        DB::table('about_us')->insert($about);
        // dd('inserted');
        return redirect('admin/about/list');
    }

    public function delete($id){
        $ban = DB::table('about_us')->where('id', $id)->first();
        $path = public_path('') . '/admin/aboutpic/' . $ban->image;
        // dd($path);
        if (file_exists($path) && is_file($path)) {
            unlink($path);
        }
        // dd('delete');
        DB::table('about_us')->where('id', $id)->delete();
        // dd('deleted');
        return back()->with('danger', 'user is removed');
    }

    public function edite($id){
           // dd($id);
           $about =DB::table('about_us')->where('id',$id)->first();
           // dd($banner);
           return view('admin/about/edite', compact('about'));
    }

    public function update(Request $req, $id){
        $image="";
        if($req->has('file')){
            $file=$req->file('file');
            $image=$file->getClientOriginalName();
            $file->move('public/admin/aboutpic/' ,$image);
        }
        else{
            $image=$req->old_file;
        }
        $aboutdata=[
            'title'=>$req->title,
            'description'=>$req->description,
            'image'=>$image,
        ];
        DB::table('about_us')->where('id', $id)->update($aboutdata);
        return redirect('admin/about/list');
    }
}
