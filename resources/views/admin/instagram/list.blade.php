@extends('admin.master')
@section('content')
<main id="main" class="main">
    <div class="pagetitle">
        <h1>Dashboard</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.html">Bannner</a></li>
                <li class="breadcrumb-item active">list</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->
    <section class="section dashboard">
        <div class="row">
            <!-- Left side columns -->
            <div class="col-lg-12">
                <div class="row">
                    <div class="card ">
                        <div class="card-body mt-4">
                        <a href="{{url('admin/instagram/create')}}" class="btn btn-info btn-large">+ADD Record</a>
                        <table class="table table-bordered table-responsive table-hover">
                                <thead>
                                    <tr class="text-center">
                                        <th>image</th>
                                       
                                        <th>action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($insta as $instagram)
                                     @php
                                       $image="";
                                       if($instagram->image !=""){
                                        $image='public/admin/instagrampic/'.$instagram->image;
                                       }
                                       else{
                                         $image ='public/admin/dummy.jpg';
                                       }
                                     @endphp
                                    <tr>
                                        <td><img src="{{url($image)}}" alt="" width="100"></td>
                                       
                                        <td>
                                            <a href="{{url('admin/instagram/edite', $instagram->id)}}" class="btn btn-primary btn-sm">Edit</a>
                                            <a href="{{url('admin/instagram/delete',$instagram->id)}}" class="btn btn-danger btn-sm">X</a>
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