<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use DB;
use Symfony\Component\CssSelector\Node\FunctionNode;

use function PHPUnit\Framework\fileExists;

class CetagoryController extends Controller
{
    public function list(){
        // dd('cetagory');
        $cetagory=DB::table('categories')->get();
        return view('admin.cetagory.list', compact('cetagory'));
    }

    public function create(){
        // dd('create');
        return view('admin/cetagory/create');
    }

    public function  insert(Request $req) {
        // dd($req->all());
        $image="";
        if($req->has('file')){
            $file= $req->file('file');
            $image= $file->getClientOriginalName();
            // dd($image);
            $file->move('public/admin/cetagorypic/',$image);

        }
        $data =[
            'name' =>$req->name,
            'image'=>$image,
        ];
        DB::table('categories')->insert($data);
        // dd('inserted recored');
        return redirect('admin/cetagory/list')->with('success', 'record inserted');
    }

    public function edite($id){
        // dd('edite');
        $cetagory=DB::table('categories')->where('id',$id)->first();
        return view('admin/cetagory/edite',compact('cetagory'));
    }

    public function update(Request $req ,$id){
        // dd('update');
        $image="";
        if($req->has('file')){
            $file=$req->file('file');
            $image=$file->getClientOriginalName();
            $file->move('public/admin/cetagorypic/',$image);

        }
        else{
            $image = $req->old_file;
        }
        $data=[
            'name'=>$req->name,
            'image'=>$image
        ];
        DB::table('categories')->where('id',$req->id)->update($data);
        return redirect('admin/cetagory/list');
    }
     
    public function delete($id){
        $ban = DB::table('categories')->where('id', $id)->first();
        $path = public_path('') . '/admin/cetagorypic/' . $ban->image;
        // dd($path);
        if (file_exists($path) && is_file($path)) {
            unlink($path);
        }
        // dd('delete');
        DB::table('categories')->where('id', $id)->delete();
        // dd('deleted');
        return back()->with('danger', 'user is removed');
    }
}
