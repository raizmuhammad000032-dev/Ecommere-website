@extends('admin.master')
@section('content')
<main id="main" class="main">
    <div class="pagetitle">
        <h1>Dashboard</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.html">User/list</a></li>
                <li class="breadcrumb-item active">Dashboard</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->
    <section class="section dashboard">
        <div class="row">
            <!-- Left side columns -->
            
            @if(session()->has('success'))
            <div class="alert alert-success">{{ session()->get('success')}}</div>
            @endif
            @if(session()->has('danger'))
            <div class="alert alert-danger">{{ session()->get('danger')}}</div>
            @endif
            
            <div class="col-lg-12">
                <div class="row">
                    <div class="card ">
                        <div class="card-body mt-4">
                        <a href="{{url('admin/user/create')}}" class="btn btn-info btn-large">+ADD Record</a>
                        <table class="table table-bordered table-responsive table-hover">
                                <thead>
                                    <tr class="text-center">
                                        <th>name</th>
                                        <th>email</th>
                                        <th>phone</th>
                                        <th>password</th>
                                        <th>role</th>
                                        <th>image</th>
                                        <th>Token</th>
                                        <th>action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($users as $user)
                                     @php
                                       $image="";
                                       if($user->image !=""){
                                        $image='public/admin/userpic/'.$user->image;
                                       }
                                       else{
                                         $image ='public/admin/dummy.jpg';
                                       }
                                     @endphp
                                    <tr> 
                                        <td>{{$user->name}}</td>
                                        <td>{{$user->email}}</td>
                                        <td>{{$user->phone}}</td>
                                        <td>{{$user->password}}</td>
                                        <td>{{$user->role}}</td>
                                        <td><img src="{{url($image)}}" alt="" width="100"></td>
                                        <td class="text-center">{{$user->token_forget}}</td>
                                        <td>
                                            <a href="{{url('admin/user/edit',$user->id)}}" class="btn btn-primary btn-sm">Edit</a>
                                            <a href="{{url('admin/user/delete',$user->id)}}" class="btn btn-danger btn-sm">X</a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                        </table>
                    </div>
                </div>
               </div>
            </div>
            <!-- End Left side columns -->
        </div>
    </section>
</main><!-- End #main -->
@endsection