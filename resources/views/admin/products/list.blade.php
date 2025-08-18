@extends('admin.master')
@section('content')
<main id="main" class="main">
    <div class="pagetitle">
        <h1>Dashboard</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.html">Cetagory</a></li>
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
                        <a href="{{url('admin/products/create')}}" class="btn btn-info btn-large">+ADD Record</a>
                        <table class="table table-bordered table-responsive table-striped">
                                <thead>
                                    <tr class="text-center">
                                        <th>Name</th>
                                        <th>Price</th>
                                        <th>Type</th>
                                        <th>Image</th>
                                        <th>Discout</th>
                                       
                                        <th>action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($products as $product)
                                     @php
                                       $image="";
                                       if($product->image !=""){
                                        $image='public/admin/productpic/'.$product->image;
                                       }
                                       else{
                                         $image ='public/admin/dummy.jpg';
                                       }
                                     @endphp
                                    <tr> 
                                        <td>{{$product->name}}</td>
                                        <td>{{$product->price}}</td>
                                        <td>{{$product->type}}</td>
                                        
                                        <td><img src="{{url($image)}}" alt="" width="100">
                                         <ul class="nav">
                                            @php $imagess =DB::table('product_details')->where('product_id', $product->id)->get();
                                            @endphp
                                           @foreach($imagess as $img)
                                                <li class="my-2 mx-auto">
                                                    <img src="{{url('public/admin/productpic/related',$img->related_image)}}" 
                                                    class="img-fluid" width="40px" alt="">
                                                </li>
                                           @endforeach
                                         </ul>
                                    
                                        </td>
                                        <td>{{$product->discount}}</td>
                                       
                                        <td>
                                            <a href="{{url('admin/products/edite', $product->id)}}" class="btn btn-primary btn-sm">Edit</a>
                                            <a href="{{url('admin/products/delete',$product->id)}}" class="btn btn-danger btn-sm">X</a>
                                            <a href="{{url('admin/products/product_detail',$product->id)}}" class="btn btn-info btn-sm">show</a>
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