
    <!-- Start Instagram Feed  -->
    <div class="instagram-box">
        <div class="main-instagram owl-carousel owl-theme">
            @php $instagram=DB::table('instagrams_images')->get() @endphp
            @foreach($instagram as $insta)
            <div class="item">
                <div class="ins-inner-box">
                    <img src="{{url('public/admin/instagrampic',$insta->image)}}" alt="" />
                    <div class="hov-in">
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    <!-- End Instagram Feed  -->


<!-- Start Footer  -->
<footer>
        <div class="footer-main">
            <div class="container">
                <div class="row">
                    <div class="col-lg-4 col-md-12 col-sm-12">
                        <div class="footer-widget">
                            <h4>About ThewayShop</h4>
                            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.
                                </p>
                            <ul>
                                <li><a href="#"><i class="fab fa-facebook" aria-hidden="true"></i></a></li>
                                <li><a href="#"><i class="fab fa-twitter" aria-hidden="true"></i></a></li>
                                <li><a href="#"><i class="fab fa-linkedin" aria-hidden="true"></i></a></li>
                                <li><a href="#"><i class="fab fa-google-plus" aria-hidden="true"></i></a></li>
                                <li><a href="#"><i class="fa fa-rss" aria-hidden="true"></i></a></li>
                                <li><a href="#"><i class="fab fa-pinterest-p" aria-hidden="true"></i></a></li>
                                <li><a href="#"><i class="fab fa-whatsapp" aria-hidden="true"></i></a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-12 col-sm-12">
                        <div class="footer-link">
                            <h4>Information</h4>
                            <ul>
                                <li><a href="#">About Us</a></li>
                                <li><a href="#">Customer Service</a></li>
                                <li><a href="#">Our Sitemap</a></li>
                                <li><a href="#">Terms &amp; Conditions</a></li>
                                <li><a href="#">Privacy Policy</a></li>
                                <li><a href="#">Delivery Information</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-12 col-sm-12">
                        <div class="footer-link-contact">
                            <h4>Contact Us</h4>
                            @php $settings=DB::table('setting')->first(); @endphp
                            <ul>
                                <li>
                                    <p><i class="fas fa-map-marker-alt"></i>Address: south waziristan/<br>{{$settings->address}} </p>
                                </li>
                                <li>
                                    <p><i class="fas fa-phone-square"></i>Phone: <a href="tel:+1-888705770">{{$settings->phone}}</a></p>
                                </li>
                                <li>
                                    <p><i class="fas fa-envelope"></i>Email: <a href="mailto:contactinfo@gmail.com">{{$settings->email}}</a></p>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <!-- End Footer  -->

    <!-- Start copyright  -->
    <div class="footer-copyright">
        <p class="footer-company">All Rights Reserved. &copy; 2025 <a href="#">Mr Ecommerce</a> Design By :
            <a href="">Mr  design</a></p>
    </div>
    <!-- End copyright  -->

    <a href="#" id="back-to-top" title="Back to top" style="display: none;">&uarr;</a>

    <!-- ALL JS FILES -->
    <script src="{{url('public/front/js/jquery-3.2.1.min.js')}}"></script>
    <script src="{{url('public/front/js/popper.min.js')}}"></script>
    <script src="{{url('public/front/js/bootstrap.min.js')}}"></script>
    <!-- ALL PLUGINS -->
    <script src="{{url('public/front/js/jquery.superslides.min.js')}}"></script>
    <script src="{{url('public/front/js/bootstrap-select.js')}}"></script>
    <script src="{{url('public/front/js/inewsticker.js')}}"></script>
    <script src="{{url('public/front/js/bootsnav.js')}}"></script>
    <script src="{{url('public/front/js/images-loded.min.js')}}"></script>
    <script src="{{url('public/front/js/isotope.min.js')}}"></script>
    <script src="{{url('public/front/js/owl.carousel.min.js')}}"></script>
    <script src="{{url('public/front/js/baguetteBox.min.js')}}"></script>
    <script src="{{url('public/front/js/form-validator.min.js')}}"></script>
    <script src="{{url('public/front/js/contact-form-script.js')}}"></script>
    <script src="{{url('public/front/js/custom.js')}}"></script>
</body>

</html>