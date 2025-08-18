@extends('frontmaster')

@section('body')

    <!-- Start All Title Box -->
    <div class="all-title-box">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <h2>Services</h2>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Services</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- End All Title Box -->

    <!-- Start Services  -->
    <div class="services-box-main">
        <div class="container">
            <div class="row my-5">

             

               @foreach($ourservices as $services)
                <div class="col-sm-6 col-lg-4">
                    <div class="service-block-inner">
                        <h3>{{$services->title}}</h3>
                        <p>{{$services->description}}</p>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="row my-4">
                <div class="col-12">
                    <h2 class="noo-sh-title">Meet Our Team</h2>
                </div>
                @foreach($ourteam as $team)
                <div class="col-sm-6 col-lg-3">
                    <div class="hover-team">
                        <div class="our-team"> <img src="{{url('public/admin/ourteampic/'.$team->image)}}" alt="" />
                            <div class="team-content">
                                <h3 class="title">M riaz</h3> <span class="post">Web Developer</span> </div>
                            <ul class="social">
                                <li>
                                    <a href="#" class="fab fa-facebook"></a>
                                </li>
                                <li>
                                    <a href="#" class="fab fa-twitter"></a>
                                </li>
                                <li>
                                    <a href="#" class="fab fa-google-plus"></a>
                                </li>
                                <li>
                                    <a href="#" class="fab fa-youtube"></a>
                                </li>
                            </ul>
                            <div class="icon"> <i class="fa fa-plus" aria-hidden="true"></i> </div>
                        </div>
                        <div class="team-description">
                            <p>{{$team->description}}</p>
                        </div>
                        <hr class="my-0"> </div>
                </div>
                @endforeach
            </div>

        </div>
    </div>
    <!-- End Services -->

    <!-- Start Instagram Feed  -->
   

@endsection