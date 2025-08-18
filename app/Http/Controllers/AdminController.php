<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;

use function PHPUnit\Framework\fileExists;

class AdminController extends Controller
{
    public function index()
    {
        // dd('testing');
        $count_products=DB::table('products')->count();
        $cout_banners=DB::table('banners')->count();
        $count_ceta=DB::table('categories')->count();
        return view('admin/index', compact('count_products', 'cout_banners','count_ceta'));
    }


    public function create()
    {
       

        return view('admin/user/create');
    }
    public function list()
    {
        // dd('list');
        // $users = DB::table('users')->get();
        $users = DB::table('users')->get();
        return view('admin/user/list', compact('users'));
        // return view('admin/user/list');
    }


/*
|--------------------------------------------------------------------------
|                        INSERT SECTION START HERE:
|--------------------------------------------------------------------------
*/
    public function insert(Request $req)
    {
        // dd($req->all());
        $image = "";
        if ($req->has('file')) {
            $file = $req->file('file');
            $image = $file->getClientOriginalName();
            // dd($image);
            $file->move('public/admin/userpic/', $image);
        }
        $row = [
            'name' => $req->name,
            'email' => $req->email,
            'phone' => $req->phone,
            'password' => $req->password,
            'role' => $req->role,
            'image' => $image,
        ];
        // dd($row);/

        DB::table('users')->insert($row);

        //send mail code
        $details = [

            'name' => $req->name,

            'email' => 'your account is created:' . $req->email

        ];
        //  dd($details);
        \Mail::to($req->email)->send(new \App\Mail\MyTestMail($details));

        // dd("Email is Sent.");
        //email end here
        return redirect('admin/user/list')->with('success', 'record inserted');
    }
/*
|--------------------------------------------------------------------------
|                        INSERT SECTION END HERE:
|--------------------------------------------------------------------------
*/

/*
|--------------------------------------------------------------------------
|                        DELETE SECTION START HERE:
|--------------------------------------------------------------------------
*/
public function messagelist(){
    // dd('message list');
    $messages= DB::table('messages')->get();

    return view('admin/message/list', compact('messages'));
}
    public function delete($id)
    {
        $user = DB::table('users')->where('id', $id)->first();
        $path = public_path('') . '/admin/userpic/' . $user->image;
        // dd($path);
        if (file_exists($path) && is_file($path)) {
            unlink($path);
        }
        // dd('delete');
        DB::table('users')->where('id', $id)->delete();
        // dd('deleted');
        return back()->with('danger', 'user is removed');
    }
/*
|--------------------------------------------------------------------------
|                        DELETE SECTION END HERE:
|--------------------------------------------------------------------------
*/


/*
|--------------------------------------------------------------------------
|                        EDIT SECTION START HERE:
|--------------------------------------------------------------------------
*/
    public function edit($id)
    {
        // dd($id);
        $user = DB::table('users')->where('id', $id)->first();
        // dd($user);
        return view('admin/user/edit', compact('user'));
    }

/*
|--------------------------------------------------------------------------
|                        EDIT SECTION END HERE:
|--------------------------------------------------------------------------
*/


/*
|--------------------------------------------------------------------------
|                        UPDATE SECTION START HERE:
|--------------------------------------------------------------------------
*/
    public function update(Request $req, $id)
    {
        // dd($req->all());
        $image = "";
        if ($req->has('file')) {
            $file = $req->file('file');
            $image = $file->getClientOriginalName();
            $file->move('public/admin/userpic/', $image);
        } else {
            $image = $req->old_file;
        }
        $data = [
            'name' => $req->name,
            'email' => $req->email,
            'phone' => $req->phone,
            'password' => $req->password,
            'role' => $req->role,
            'image' => $image,
        ];
        DB::table('users')->where('id', $req->id)->update($data);
        // dd($data);
        return redirect('admin/user/list');
    }
    /*
|--------------------------------------------------------------------------
|                        UPDATE SECTION END HERE:
|--------------------------------------------------------------------------
*/

/*
|--------------------------------------------------------------------------
|                        LOGIN SECTION START HERE:
|--------------------------------------------------------------------------
*/

    public function login()
    {
        // dd('login');
        return view('login');
    }
    public function user_login(Request $req)
    {
        // // dd('resssskskksks');
        // // dd($req->all());
        $user = DB::table('users')->where('email', $req->email)->where('password', $req->password)->first();

        // // dd($user);
        if (isset($user) && $user->email != "") {
            $role = "";
            if ($user->role == 'admin') {
                $role = $user->role;
                session()->put('check_user', $user);
                session()->put('check_confrim', $role);
                return redirect('admin/user/list');
            } else {
                session()->flush();
                return back();
            }
        } else {
            return back();
        }
    }
/*
|--------------------------------------------------------------------------
|                        LOGIN SECTION END HERE:
|--------------------------------------------------------------------------
*/


/*
|--------------------------------------------------------------------------
|                        LOGOUT SECTION START HERE:
|--------------------------------------------------------------------------
*/

    public function logout()
    {
        // dd('logout');
        session()->flush();
        return redirect('login');
    }
/*
|--------------------------------------------------------------------------
|                        LOGOUT SECTION END HERE:
|--------------------------------------------------------------------------
*/

/*
|--------------------------------------------------------------------------
|                       FORGET SECTION START HERE:
|--------------------------------------------------------------------------
*/
    // password forget start here

    public function forget()
    {
        // dd('forget');
        return view('forget');
    }

    public function forget_check(Request $req)
    {
        // dd($req->email);
        /// token creating for security
        $length = 40;
        $characters = '1234567890abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charlength = strlen($characters);
        $token = '';
        for ($i = 0; $i < $length; $i++) {
            $token .= $characters[rand(0, $charlength - 1)];
        }
        $user = DB::table('users')->where('email', $req->email)->first();
        $final_token = $token . '-riaz-' . $user->id . '-';
        DB::table('users')->where('id', $user->id)->update(['token_forget' => $final_token]);
        // dd($user);
        $url = url('');
        $output = "";
        $output .= '<a href="' . $url . '/newpassword?token=' . $final_token . '" class="btn btn-success" >click here</a>';
        // $output =$url;
        // dd($output);
        if ($user != "" && $req->email === $user->email) {
            $details = [
                'name' => 'click here to forgot password',
                'email' => $output,
            ];
            //   dd($details);
            // dd($user->email);
            \Mail::to($user->email)->send(new \App\Mail\MyTestMail($details));
            return back()->with('danger', 'check your email');
        } else {
            return back()->with('danger', 'email not found');
        }
    }
    // password forget end here
/*
|--------------------------------------------------------------------------
|                        FORGET SECTION END HERE:
|--------------------------------------------------------------------------
*/

/*
|--------------------------------------------------------------------------
|                        NEW PASSWORD SECTION START HERE:
|--------------------------------------------------------------------------
*/


    public function new_password()
    {
        $token = $_GET['token'] ?? "";
        // dd('new passwor');
        if ($token != "") {
            // dd('password here');
            return view('newpassword', compact('token'));
        } else {
            return redirect('login')->with('success', "can't access directly this pade");
        }
    }

    //password update 
    public function passwordupdate(Request $req)
    {
        //   dd($req->all());
        $data = [
            'password' => $req->password,

        ];
        //   dd($data);
        DB::table('users')->where('email', $req->email)->update($data);
        return redirect('login')->with('danger', 'password updated success');
    }
    /*
|--------------------------------------------------------------------------
|                        NEW PASSWORD SECTION END HERE:
|--------------------------------------------------------------------------
*/
}
