<!-- Start Main Top -->
<div class="main-top">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                <div class="text-slid-box">
                    <div id="offer-box" class="carouselTicker">
                        <ul class="offer-box">
                            <li>
                                <i class="fab fa-opencart"></i> Off 10%! shop Now Man
                            </li>
                            <li>
                                <i class="fab fa-opencart"></i> 50% - 80% off on Fashion
                            </li>
                            <li>
                                <i class="fab fa-opencart"></i> 20% off Entire Purchase Promo code: offT20
                            </li>
                            <li>
                                <i class="fab fa-opencart"></i> Off 50%! shop Now
                            </li>
                            <li>
                                <i class="fab fa-opencart"></i> Off 10%! shop Now Man
                            </li>
                            <li>
                                <i class="fab fa-opencart"></i> 50% - 80% off on Fashion
                            </li>
                            <li>
                                <i class="fab fa-opencart"></i> 20% off Entire Purchase Promo code: offT20
                            </li>
                            <li>
                                <i class="fab fa-opencart"></i> Off 50%! shop Now
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            @php $settings =DB::table('setting')->first() @endphp

            <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                <div class="custom-select-box">
                    <select id="basic" class="selectpicker show-tick form-control" data-placeholder="$ USD">
                        <option>¥ JPY</option>
                        <option>$ USD</option>
                        <option>€ EUR</option>
                    </select>
                </div>
                <div class="right-phone-box">
                    <p>Call US :- <a href="#">{{$settings->phone }}</a></p>
                </div>
                <div class="our-link">
                    <ul>
                        <li><a href="{{url('frontend/my_account')}}">My Account</a></li>
                        <li><a href="#">{{$settings->location}}</a></li>
                        <li><a href="{{url('frontend/contact_us')}}">Contact Us</a></li>

                    </ul>
                </div>
            </div>

        </div>
    </div>
</div>
<!-- End Main Top -->

<!-- Start Main Top -->
<header class="main-header">
    <!-- Start Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light navbar-default bootsnav">
        <div class="container">
            <!-- Start Header Navigation -->
            <div class="navbar-header">
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbar-menu" aria-controls="navbars-rs-food" aria-expanded="false" aria-label="Toggle navigation">
                    <i class="fa fa-bars"></i>
                </button>
                <a class="navbar-brand" href="{{url('index')}}"><img src="images/logo.png" class="logo" alt=""></a>
            </div>
            <!-- End Header Navigation -->

            <!-- Collect the nav links, forms, and other content for toggling -->
            <div class="collapse navbar-collapse" id="navbar-menu">
                <ul class="nav navbar-nav ml-auto" data-in="fadeInDown" data-out="fadeOutUp">
                    <li class="nav-item active"><a class="nav-link" href="{{url('frontend/index')}}">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{url('frontend/about')}}">About Us</a></li>
                    <li class="dropdown megamenu-fw">
                        <a href="#" class="nav-link dropdown-toggle arrow" data-toggle="dropdown">Product</a>
                        <ul class="dropdown-menu megamenu-content" role="menu">
                            <li>
                                <div class="row">
                                    <div class="col-menu col-md-3">
                                        <h6 class="title">Top</h6>
                                        <div class="content">
                                            <ul class="menu-col">
                                                <li><a href="{{url('shop')}}">Jackets</a></li>
                                                <li><a href="{{url('shop')}}">Shirts</a></li>
                                                <li><a href="{{url('shop')}}">Sweaters & Cardigans</a></li>
                                                <li><a href="{{url('shop')}}">T-shirts</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <!-- end col-3 -->
                                    <div class="col-menu col-md-3">
                                        <h6 class="title">Bottom</h6>
                                        <div class="content">
                                            <ul class="menu-col">
                                                <li><a href="{{url('shop')}}">Swimwear</a></li>
                                                <li><a href="{{url('shop')}}">Skirts</a></li>
                                                <li><a href="{{url('shop')}}">Jeans</a></li>
                                                <li><a href="{{url('shop')}}">Trousers</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <!-- end col-3 -->
                                    <div class="col-menu col-md-3">
                                        <h6 class="title">Clothing</h6>
                                        <div class="content">
                                            <ul class="menu-col">
                                                <li><a href="{{url('shop')}}">Top Wear</a></li>
                                                <li><a href="{{url('shop')}}">Party wear</a></li>
                                                <li><a href="{{url('shop')}}">Bottom Wear</a></li>
                                                <li><a href="{{url('shop')}}">Indian Wear</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="col-menu col-md-3">
                                        <h6 class="title">Accessories</h6>
                                        <div class="content">
                                            <ul class="menu-col">
                                                <li><a href="{{url('shop')}}">Bags</a></li>
                                                <li><a href="{{url('shop')}}">Sunglasses</a></li>
                                                <li><a href="{{url('shop')}}">Fragrances</a></li>
                                                <li><a href="{{url('shop')}}">Wallets</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <!-- end col-3 -->
                                </div>
                                <!-- end row -->
                            </li>
                        </ul>
                    </li>
                    <li class="dropdown">
                        <a href="#" class="nav-link dropdown-toggle arrow" data-toggle="dropdown">shop</a>
                        <ul class="dropdown-menu">
                            <li><a href="{{url('frontend/cart')}}">Cart</a></li>
                            <li><a href="{{url('frontend/checkout')}}">Checkout</a></li>
                            <li><a href="{{url('frontend/my_account')}}">My Account</a></li>
                            <li><a href="{{url('frontend/wishlist')}}">Wishlist</a></li>
                            <li><a href="{{url('frontend/shop_detail')}}">shop Detail</a></li>
                        </ul>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="{{url('frontend/service')}}">Our Service</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{url('frontend/contact_us')}}">Contact Us</a></li>
                </ul>
            </div>
            <!-- /.navbar-collapse -->

            <!-- Start Atribute Navigation -->
            <div class="attr-nav">
                <ul>
                    <li class="search"><a href="#"><i class="fa fa-search"></i></a></li>

                    <li class="side-menu">
                        <a href="#">
                            <i class="fa fa-shopping-bag"></i>
                            @php
                            $all = Cart::getContent();
                            @endphp
                            <span class="badge">{{$all->count() ?? 0}}</span>
                        </a>
                    </li>
                    <li>
                        <div class="dropdown">
                            <button type="button" class="btn btn-primary dropdown-toggle btn-sm m-4" data-toggle="dropdown">
                                In/Out
                            </button>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="{{url('temp_logout')}}">Logout</a>
                                <a class="dropdown-item" href="{{url('tem_login')}}">Login</a>

                            </div>
                        </div>
                    </li>

                </ul>
            </div>
            <!-- End Atribute Navigation -->
        </div>
        <!-- Start Side Menu -->
        <div class="side">
            <a href="#" class="close-side"><i class="fa fa-times"></i></a>
            <li class="cart-box">
                <ul class="cart-list">
                    @foreach(\Cart::session(1)->getContent() as $item)
                    <li>
                        <a href="#" class="photo"><img src="images/img-pro-01.jpg" class="cart-thumb" alt="" /></a>
                        <h6><a href="#">{{$item->name}} </a></h6>
                        <p>1x - <span class="price">${{$item->price}}.00</span></p>
                    </li>
                    @endforeach
                    <li class="total">
                        <a href="{{url('frontend/cart')}}" class="btn btn-default hvr-hover btn-cart">VIEW CART</a>
                        <span class="float-right"><strong>Total</strong>: ${{\Cart::session(1)->getTotal()}}.00</span>
                    </li>
                </ul>
            </li>
        </div>
        <!-- End Side Menu -->
    </nav>
    <!-- End Navigation -->
</header>
<!-- End Main Top -->

<!-- Start Top Search -->
<div class="top-search">
    <div class="container">
        <div class="input-group">
            <span class="input-group-addon"><i class="fa fa-search"></i></span>
            <input type="text" class="form-control" placeholder="Search">
            <span class="input-group-addon close-search"><i class="fa fa-times"></i></span>
        </div>
    </div>
</div>
<!-- End Top Search -->