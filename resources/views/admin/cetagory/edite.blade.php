@extends('admin.master')
@section('content')
<main id="main" class="main">
    <div class="pagetitle">
        <h1>Dashboard</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.html">Cetagory</a></li>
                <li class="breadcrumb-item active">Create</li>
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
                        <form action="{{url('admin/cetagory/update', $cetagory->id)}}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group">
                                <label >Name:</label>
                                <input type="text" class="form-control" name="name" placeholder="Enter title" value="{{$cetagory->name}}">
                                <input type="hidden" class="form-control" name="id" placeholder="Enter title" value="{{$cetagory->id}}">
                            </div>
                        
                            <div class="form-group">
                                <label>Image:</label>
                                <input type="file" class="form-control" name="file">
                                <input type="hidden" class="form-control" name="old_file" value="{{$cetagory->image}}">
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