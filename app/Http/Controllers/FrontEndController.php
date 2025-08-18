<?php

namespace App\Http\Controllers;

use Illuminate\Cache\RedisTaggedCache;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use DB;

class FrontEndController extends Controller
{
    public function index()
    {
        $banner = DB::table('banners')->get();
        $cetagories = DB::table('categories')->get();
        $products = DB::table('products')->where('type', 'New')->get();
        $products2 = DB::table('products')->where('type', 'Sale')->get();
        $blogs = DB::table('blogs')->get();
        $settings = DB::table('setting')->get();
        return view('frontend/index', compact('banner', 'cetagories', 'products', 'products2', 'blogs', 'settings'));
    }

    public function about()
    {
        // dd('about');
        $abouts = DB::table('about_us')->get();
        $ourteam = DB::table('ourteam')->get();
        $descriptions = DB::table('aboutdescription')->get();
        return view('frontend/about', compact('abouts', 'ourteam', 'descriptions'));
    }

    public function contact_us()
    {
        $settings = DB::table('setting')->get();
        return view('frontend/contact_us', compact('settings'));
    }

    public function checkout()
    {

        return view('frontend/checkout');
    }

    public function service()
    {
        $ourservices = DB::table('ourservices')->get();
        $ourteam = DB::table('ourteam')->get();

        return view('frontend/service', compact('ourservices', 'ourteam'));
    }

    public function my_account()
    {
        return view('frontend/my_account');
    }

    public function cart()
    {
        return view('frontend/cart');
    }
    public function shop_detail($id)
    {
        //    dd($id);
        $shop_details = DB::table('product_details')->where('product_id', $id)->get();
        $productshere = DB::table('products')->get();
        $productshop = DB::table('products')->where('id',$id)->first();
        //    dd($productshere->image);
        return view('frontend/shop_detail', compact('shop_details', 'productshere','productshop'));
    }

    public function shop()
    {
        return view('frontend/shop');
    }

    public function wishlist()
    {
        return view('frontend/wishlist');
    }

    // composer require "darryldecode/cart"

    // message from user 
    public function insert(Request $req)
    {
        // dd($req->all());
        $message = [
            'name' => $req->name,
            'email' => $req->email,
            'subject' => $req->subject,
            'message' => $req->message,
        ];

        DB::table('messages')->insert($message);

        // dd('inserted ');
        return back();
    }
    // composer require "darryldecode/cart"

    public function add_to_cart(Request $request)
    {

        if ($request->size =="") {

            return back();
        }

        $products = DB::table('products')->where('id', $request->product_id)->first();
        $unique = $products->id . '-' . $request->size;
        if ($products) {
            $cartitem =  \Cart::session(1)->get($unique);
            if ($cartitem) {
                \Cart::update($unique, array(
                    'quantity' => $request->qty,
                ));
            } else {
                \Cart::session(1)->add(array(
                    'id' => $unique,
                    'name' => $products->name,
                    'price' => ($products->price - $products->discount),
                    'quantity' => $request->qty,
                    'attributes' => array(
                        'size' => $request->size,
                        'discount' => $products->discount,
                    ),

                ));
            }
        }

        return redirect('frontend/cart');
    }

    public function remove_item($id)
    {
        // dd('remove');
        \Cart::session(1)->remove($id);
        return back();
    }

    // order place here 
    public function check(Request $req)
    {
        // dd($req->all());
        $arr = [
            'name' => $req->name,
            'email' => $req->email,
            'phone' => $req->phone,
            'address1' => $req->address1,
            'address2' => $req->address2,
            'country' => $req->country,
            'state' => $req->state,
            'zip_code' => $req->zip_code,
            'total' => \Cart::session(1)->getTotal(),
        ];
        // dd($arr);
        $order_id = DB::table('orders')->insertGetId($arr);
        foreach (\Cart::session(1)->getContent() as $item) {
            $details =
                [
                    'order_id' => $order_id,
                    'name' => $item->name,
                    'price' => $item->price,
                    'discount' => $item->attributes->discount,
                    'size' => $item->attributes->size,
                    'product_id' => $item->id,
                ];
            // dd($details);
            DB::table('order_details')->insert($details);
        }

        \Cart::clear();

        return redirect('frontend/index');
    }

    public function tem_login()
    {
        // dd('tem_login');
        return view('tem_login');
    }

    public function temp_login(Request $req)
    {
        // // dd('resssskskksks');
        // dd($req->all());
        $user = DB::table('frontusers')->where('email', $req->email)->where('password', $req->password)->first();

        // dd($user);
        if (isset($user) && $user->email != "") {
            $role = "";
            if ($user->status == 0) {
                $role = $user->status;
                session()->put('check_user', 1);
                session()->put('check_confrim', 0);
                   return redirect('frontend/index');
            } else {
                session()->flush();
                return back();
            }
        } else {
            return back();
        }
     
    }

     public function insert_user(Request $req){
        // dd($req->all());
        
        $users= [
            'name'=>$req->name,
            'email'=>$req->email,
            'password'=>$req->password,
        ];
        DB::table('frontusers')->insert($users);
        $user = DB::table('frontusers')->where('email', $req->email)->where('password', $req->password)->first();
        if (isset($user) && $user->email != "") {
            $role = "";
            if ($user->status == 0) {
                $role = $user->status;
                session()->put('check_user', 1);
                session()->put('check_confrim', 0);
                   return redirect('frontend/index');
            } else {
                session()->flush();
                return back();
            }
        } else {
            return back();
        }
     }
    public function logout()
    {
        // dd('logout');
        session()->flush();
        return redirect('tem_login');
    }
}
