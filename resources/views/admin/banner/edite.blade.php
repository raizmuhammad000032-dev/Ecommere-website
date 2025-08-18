@extends('admin.master')
@section('content')
<main id="main" class="main">
    <div class="pagetitle">
        <h1>Dashboard</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.html">Banner</a></li>
                <li class="breadcrumb-item active">Edite</li>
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
                        <form action="{{url('admin/banner/update',$banner->id) }}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group">
                                <label >Title:</label>
                                <input type="text" class="form-control" name="title" placeholder="Enter title" value="{{$banner->title}}" >
                                <input type="hidden" class="form-control" name="id" placeholder="Enter title" value="{{$banner->id}}" >
                            </div>
                            <div class="form-group">
                                <label >description:</label>
                                <textarea type="text" class="form-control" name="description" placeholder="Enter description" 
                                  value="{{$banner->description}}" >
                                  {{$banner->description}}
                                </textarea>
                            </div>
                            <div class="form-group">
                                <label>Image:</label>
                                <input type="file" class="form-control" name="file" >
                                <input type="hidden" class="form-control" name="old_file" value="{{$banner->image}}">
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