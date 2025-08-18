@extends('admin.master')
@section('content')
<main id="main" class="main">
    <div class="pagetitle">
        <h1>Dashboard</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.html">setting</a></li>
                <li class="breadcrumb-item active">create</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->
    <section class="section dashboard">
        <div class="row">
            <!-- Left side columns -->
            <div class="col-lg-12">
                <div class="row">

                   <div class="card">
                    <div class="card-body py-3">
                        <form action="{{url('admin/setting/update' , $settings->id)}}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group">
                                <label >phone:</label>
                                <input type="text" class="form-control" name="phone" placeholder="Enter phone" value="{{$settings->phone}}">
                            </div>
                            <div class="form-group">
                                <label >address:</label>
                                <input type="text" class="form-control" name="address" placeholder="Enter address" value="{{$settings->address}}" >
                            </div>
                            <div class="form-group">
                                <label >location:</label>
                                <input type="text" class="form-control" name="location" placeholder="Enter location" value="{{$settings->location}}">
                            </div>
                            <div class="form-group">
                                <label >email:</label>
                                <input type="email" class="form-control" name="email" placeholder="Enter email" value="{{$settings->email}}">
                            </div>
                            <div class="form-group">
                                <label >description:</label>
                                <textarea type="text" class="form-control" name="description" placeholder="Enter description" 
                                value="{{$settings->description}}">{{$settings->description}}</textarea>
                            </div>
                            <div class="form-group">
                                <label>logo:</label>
                                <input type="file" class="form-control" name="file">
                                <input type="hidden" class="form-control" name="old_file" value="{{$settings->image}}">
                            </div>
                           
                            <button type="submit" class="btn btn-primary mt-3">Submit</button>
                        </form>
                    </div>
                   </div>

                </div>
            </div>
            <!-- End Left side columns -->
        </div>
    </section>
</main><!-- End #main -->
@endsection