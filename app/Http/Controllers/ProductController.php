<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
class ProductController extends Controller
{
    public function list(){
        // dd('product list');
        $products =DB::table('products')->get();
        $imagess =DB::table('product_details')->get();
        return view('admin/products/list', compact('products', 'imagess'));
    }

    public function create(){
        // dd('create producet');
        return view('admin/products/create');
    }

    public function insert(Request $req){
        // dd($req->all());
        $image= "";
        if($req->has('file')){
            $file=$req->file('file');
            $image=$file->getClientOriginalName();
            $file->move('public/admin/productpic/',$image);
        }

        $product =[
            'name'=>$req->name,
            'price'=>$req->price,
            'type'=>$req->type,
            'discount'=>$req->discount,
            'image'=>$image,
        ];
        // dd($product);
       $product_id = DB::table('products')->insertGetId($product);
        // dd($product_id);
        $related_image= $req->file('related_file');
        if($req->has('related_file')){
            foreach($related_image as $pro){
                $image2 =$pro->getClientOriginalName();
                $pro->move('public/admin/productpic/related/',$image2);
                $prodata =[
                    'product_id'=>$product_id,
                    'related_image'=>$image2,
                ];
                DB::table('product_details')->insert($prodata);
            }
        }
        return redirect('admin/products/list');
    }

    public function delete($id){
        $product_image =DB::table('product_details')->where('product_id', $id)->get();
        if($product_image){
            foreach($product_image as $img){
                $path_re= public_path('') . '/admin/productpic/related/'.$img->related_image;
                if(file_exists($path_re) && is_file($path_re)){
                    unlink($path_re);
                } 
                DB::table('product_details')->where('id', $img->id)->delete();
            }
        }
        
        $pro =DB::table('products')->where('id',$id)->first();
        // dd($pro);
        $path = public_path('') . '/admin/productpic/'.$pro->image;
        if(file_exists($path) && is_file($path)){
            unlink($path);
        }
        DB::table('products')->where('id',$id)->delete();
        return back();
    }

    public function edite($id){
        $product=DB::table('products')->where('id',$id)->first();
        return view('admin/products/edite', compact('product'));
    }

    public function update(Request $req, $id){
        $image="";
        if($req->has('file')){
            $file=$req->file('file');
            $image=$file->getClientOriginalName();
            $file->move('public/admin/product/', $image);
        }
        else {
            $image = $req->old_file;
        }

        $prodata=[
            'name'=>$req->name,
            'price'=>$req->price,
            'type'=>$req->type,
            'image'=>$image,
            'discount'=>$req->discount,
        ];
        // dd($prodata);
        DB::table('products')->where('id',$req->id)->update($prodata);
        return redirect('admin/products/list');
    }

    public function details($id){
            $product_images=DB::table('product_details')->where('product_id', $id)->get();
            return view('admin/products/product_detail', compact('product_images'));
    }

    public function detail_delete($id){
        $prodct= DB::table('product_details')->where('product_id', $id)->delete();
        return back();
    }
}
