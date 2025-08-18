<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
class BannerController extends Controller
{
    public function list(){
        // dd('banner');
        $banners =DB::table('banners')->get();
        return view('admin.banner.list', compact('banners'));
    }

    public function  create(){
        // dd('create');
        return view('admin/banner/create');
    }

    public function  insert(Request $req)  {
        // dd($req->all());
          // dd($req->all());
          $image = "";
          if ($req->has('file')) {
              $file = $req->file('file');
              $image = $file->getClientOriginalName();
              // dd($image);
              $file->move('public/admin/bannerpic/', $image);
          }
          $row = [
              'title' => $req->title,
              'description' => $req->description,
             
              'image' => $image,
          ];
          // dd($row);/
  
          DB::table('banners')->insert($row);
          return redirect('admin/banner/list')->with('success', 'record inserted');
        //  return view('admin/banner/list');
      }

      public function delete($id){
        $ban = DB::table('banners')->where('id', $id)->first();
        $path = public_path('') . '/admin/bannerpic/' . $ban->image;
        // dd($path);
        if (file_exists($path) && is_file($path)) {
            unlink($path);
        }
        // dd('delete');
        DB::table('banners')->where('id', $id)->delete();
        // dd('deleted');
        return back()->with('danger', 'user is removed');
      }

      public function edite($id){
        // dd($id);
        $banner =DB::table('banners')->where('id',$id)->first();
        // dd($banner);
        return view('admin/banner/edite', compact('banner'));
      }

      public function update(Request $req, $id){
        // dd($req->all());
        $image="";
        if($req->has('file')){
            $file= $req->file('file');
            $image= $file->getClientOriginalName();
            $file->move('public/admin/bannerpic/',$image);
        }
        else{
          $image = $req->old_file;
        }
        $data=[
            'title'=>$req->title,
            'description'=>$req->description,
            'image'=> $image,
        ];

        DB::table('banners')->where('id',$req->id)->update($data);
        return redirect('admin/banner/list');
        
      }
    
}
