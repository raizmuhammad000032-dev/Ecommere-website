@extends('admin.master')
@section('content')
<main id="main" class="main">
    <div class="pagetitle">
        <h1>Dashboard</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.html">Product</a></li>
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
                        <form action="{{url('admin/products/update',$product->id)}}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group">
                                <label >Name:</label>
                                <input type="text" class="form-control" name="name" placeholder="Enter title" value="{{$product->name}}">
                            </div>
                            <div class="form-group">
                                <label >price:</label>
                                <input type="number" class="form-control" name="price" placeholder="Enter price" value="{{$product->price}}">
                            </div>
                            <div class="form-group">
                               <select name="type" id="" class=" form-control" >
                                <option value="" >--select Type--</option>
                                <option value="Sale" {{$product->type=='Sale' ? 'selected' : ""}}>Sale</option>
                                <option value="New" {{$product->type=='New' ? 'selected' : ""}}>New</option>
                               </select>
                            </div>
                            <div class="form-group">
                                <label >Discount:</label>
                                <input type="number" class="form-control" name="discount" placeholder="Enter discount" value="{{$product->discount}}">
                            </div>
                            <div class="form-group">
                                <label>Image:</label>
                                <input type="file" class="form-control" name="file">
                                <input type="hidden" class="form-control" name="old_file" value="{{$product->image}}">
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