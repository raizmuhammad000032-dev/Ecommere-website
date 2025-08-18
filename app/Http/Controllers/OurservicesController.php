<?php

namespace App\Http\Controllers;
use DB;
use Illuminate\Http\Request;

class OurservicesController extends Controller
{
    public function create(){
        return view('admin/ourservices/create');
    }
    
    public function insert(Request $req){
        $des=[
            'title'=>$req->title,
            'description'=>$req->description,
        ];
        DB::table('ourservices')->insert($des);

        return redirect('admin/ourservices/list');
    }
    public function list(){
        // dd('list');

        $services =DB::table('ourservices')->get();
        return view('admin/ourservices/list' , compact('services'));

    }

    public function delete($id){
        // dd("delelte");/
        DB::table('ourservices')->where('id', $id)->delete();
        return back();
    }
    public function edite($id) {
        $ours=DB::table('ourservices')->where('id', $id)->first();

        return view('admin/ourservices/edite', compact('ours'));
    }

    public function update(Request $req, $id){
        $ourser=[
            'title'=>$req->title,
            'description'=>$req->description,
        ];
        DB::table('ourservices')->where('id', $id)->update($ourser);
        return redirect('admin/ourservices/list');
    }
}
