@extends('admin.master')
@section('content')
<main id="main" class="main">
    <div class="pagetitle">
        <h1>Dashboard</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                <li class="breadcrumb-item active">Dashboard</li>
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
                        <form action="{{url('admin/user/insert')}}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group">
                                <label >Name:</label>
                                <input type="text" class="form-control" name="name" placeholder="Enter Name" >
                            </div>
                            <div class="form-group">
                                <label for="email">Email address:</label>
                                <input type="email" class="form-control" name="email" placeholder="Enter email" id="email">
                            </div>
                            <div class="form-group">
                                <label for="pwd">phone:</label>
                                <input type="text" class="form-control" name="phone" placeholder="Enter phone" id="pwd">
                            </div>
                            <div class="form-group">
                                <label for="pwd">Password:</label>
                                <input type="password" class="form-control" name="password" placeholder="Enter password" id="pwd">
                            </div>
                            <div class="form-group">
                                <label for=""> Role:</label>
                                <input type="role" class="form-control" name="role" placeholder="Enter role" id="pwd">
                            </div>
                            <div class="form-group">
                                <label>Image:</label>
                                <input type="file" class="form-control" name="file">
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