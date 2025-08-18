<?php

namespace App\Http\Controllers;
use DB;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function list(){
        // dd('blog list');

        $bdata= DB::table('blogs')->get();
        // dd($blogsdata);
        return view('admin/blogs/list', compact('bdata'));
    }

    public function create(){
        // dd('create blogs');
        return view('admin/blogs/create');
    }

    public function insert(Request $req){
        // dd($req->all());
        $image="";
        if($req->has('file')){
            $file=$req->file('file');
            $image=$file->getClientOriginalName();
            $file->move('public/admin/blogpic', $image);
        };

        $blogsdata=[
            'title'=>$req->title,
            'description'=>$req->description,
            'image'=>$image,
        ];
        DB::table('blogs')->insert($blogsdata);
        // dd('record inserted');
        return redirect('admin/blogs/list');
    }

    public function edite($id){
        $blogs=DB::table('blogs')->where('id', $id)->first();
        return view('admin/blogs/edite', compact('blogs'));
    }

    public function update(Request $req , $id){
        $image="";
        // dd($req->all());
        if($req->has('file')){
            $file= $req->file('file');
            $image=$file->getClientOriginalName();
            $file->move('public/admin/blogpic/', $image);

        }
        else{
            $image = $req->old_file;
          }
        $blogsdata=[
            'title'=>$req->title,
            'description'=>$req->description,
            'image'=>$image,
        ];
        DB::table('blogs')->where('id',$req->id)->update($blogsdata);
        return redirect('admin/blogs/list');
    }

    public function delete($id){
        // dd($id);
        $ban = DB::table('blogs')->where('id', $id)->first();
        $path = public_path('') .'/admin/blogpic/'.$ban->image;
        // dd($path);
        if (file_exists($path) && is_file($path)) {
            unlink($path);
        }
        // dd('delete');
        DB::table('blogs')->where('id', $id)->delete();
        // dd('deleted');
        return back()->with('danger', 'user is removed');
    
    }
}
