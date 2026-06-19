<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Index - ZenBlog Bootstrap Template</title>
    <meta name="description" content="">
    <meta name="keywords" content="">

    <!-- Favicons -->
    <link href="{{ asset('assets/img/favicon.png') }}" rel="icon">
    <link href="{{ asset('assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&family=EB+Garamond:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,500;1,600;1,700;1,800&display=swap"
        rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/aos/aos.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">

    <!-- Main CSS File -->
    <link href="{{ asset('assets/css/main.css') }}" rel="stylesheet">

    <!-- =======================================================
  * Template Name: ZenBlog
  * Template URL: https://bootstrapmade.com/zenblog-bootstrap-blog-template/
  * Updated: Aug 08 2024 with Bootstrap v5.3.3
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body class="index-page">

    <header id="header" class="header d-flex align-items-center sticky-top">
        <div class="container position-relative d-flex align-items-center justify-content-between">

            <a href="index.html" class="logo d-flex align-items-center me-auto me-xl-0">
                <!-- Uncomment the line below if you also wish to use an image logo -->
                <!-- <img src="assets/img/logo.png" alt=""> -->
                <h1 class="sitename">ZenBlog</h1>
            </a>

            <nav id="navmenu" class="navmenu">
                <ul>
                    <li><a href="{{ route('user.home') }}" class="active">Home</a></li>
                    <li><a href="{{route('user.blogs')}}">Blogs</a></li>

                </ul>
                <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
            </nav>

            <div class="header-social-links">
                {{-- <a href="#" class="twitter">Become a author</a> --}}

                @if (Auth::check())
                    @role('Admin')
                        @if (request()->routeIs(['admin.blog_list', 'admin.blog_create', 'admin.blog_edit']))
                            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                                @csrf
                                <a href="#" class="instagram"
                                    onclick="event.preventDefault(); this.closest('form').submit();">
                                    Logout
                                </a>
                            </form>
                        @else
                            <a href="{{ route('admin.blog_list') }}" class="instagram"></i>Admin Blogs</a>
                        @endif
                    @endrole
                    @role('User')
                        <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                            @csrf
                            <a href="#" class="instagram"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                Logout
                            </a>
                        </form>
                    @endrole
                @else
                    <a href="#" class="facebook" data-bs-toggle="modal" data-bs-target="#loginModal">Login</a>
                @endif

            </div>

        </div>
    </header>

    <main class="main">

        @yield('content')

    </main>
    {{-- modal --}}
    <div class="modal fade" id="loginModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Login</h5>

                    <button type="button" class="btn-close" data-bs-dismiss="modal">
                    </button>
                </div>

                <div class="modal-body">

                    <!-- Login Form -->
                    <div id="loginForm">

                        <div style="text-align:center;margin-bottom:25px;">
                            <div
                                style="width:70px;height:70px;background:linear-gradient(135deg,#667eea,#764ba2);border-radius:50%;margin:auto;display:flex;align-items:center;justify-content:center;color:#fff;font-size:30px;">
                                🔐
                            </div>

                            <h3 style="margin-top:15px;font-weight:700;color:#333;">
                                Welcome Back
                            </h3>

                            <p style="color:#888;font-size:14px;">
                                Login to continue your journey
                            </p>
                        </div>

                        <form id="loginFormData" action="{{ route('login') }}" method="post">
                            @csrf
                            @error('email')
    <div class="text-danger mt-2">
        {{ $message }}
    </div>
@enderror
                            <div class="mb-3">
                                <input type="email" name="email" class="form-control" placeholder="Email Address"
                                    style="height:50px;border-radius:12px;border:1px solid #ddd;">
                            </div>

                            <div class="mb-3">
                                <input type="password" name="password" class="form-control" placeholder="Password"
                                    style="height:50px;border-radius:12px;border:1px solid #ddd;">
                            </div>

                            <button type="submit"
                                style="width:100%;height:50px;border:none;border-radius:12px;background:linear-gradient(135deg,#667eea,#764ba2);color:#fff;font-weight:600;">
                                Login
                            </button>

                            <div style="text-align:center;margin-top:20px;">
                                <span style="color:#777;">Don't have an account?</span>
                                <a href="javascript:void(0)" onclick="showRegister()"
                                    style="color:#667eea;font-weight:600;text-decoration:none;">
                                    Register
                                </a>
                            </div>

                        </form>

                    </div>

                    <!-- Register Form -->
                    <div id="registerForm" style="display:none;">

                        <div style="text-align:center;margin-bottom:25px;">

                            <div
                                style="width:70px;height:70px;background:linear-gradient(135deg,#ff9966,#ff5e62);border-radius:50%;margin:auto;display:flex;align-items:center;justify-content:center;color:#fff;font-size:30px;">
                                👤
                            </div>

                            <h3 style="margin-top:15px;font-weight:700;color:#333;">
                                Create Account
                            </h3>

                            <p style="color:#888;font-size:14px;">
                                Join our community today
                            </p>

                        </div>

                        <form id="registerFormData" action="{{ route('register') }}" method="post">
                            @csrf
                            <div class="mb-3">
                                <input type="text" class="form-control" name="name" placeholder="Full Name"
                                    style="height:50px;border-radius:12px;">
                            </div>

                            <div class="mb-3">
                                <input type="email" class="form-control" name="email"
                                    placeholder="Email Address" style="height:50px;border-radius:12px;">
                            </div>

                            <div class="mb-3">
                                <input type="password" class="form-control" name="password" placeholder="Password"
                                    style="height:50px;border-radius:12px;">
                            </div>

                            <div class="mb-3">
                                <input type="password" class="form-control" name="password_confirmation"
                                    placeholder="Confirm Password" style="height:50px;border-radius:12px;">
                            </div>

                            <div style="background:#f8f9fa;padding:12px;border-radius:10px;margin-bottom:20px;">
                                <label style="display:flex;align-items:center;cursor:pointer;">
                                    <input type="checkbox" name="user_type"
                                        style="width:18px;height:18px;margin-right:10px;">

                                    <span style="font-weight:500;">
                                        I am an Author
                                    </span>
                                </label>
                            </div>

                            <button type="submit"
                                style="width:100%;height:50px;border:none;border-radius:12px;background:linear-gradient(135deg,#ff9966,#ff5e62);color:#fff;font-weight:600;">
                                Create Account
                            </button>

                            <div style="text-align:center;margin-top:20px;">
                                <span style="color:#777;">Already have an account?</span>

                                <a href="javascript:void(0)" onclick="showLogin()"
                                    style="color:#ff5e62;font-weight:600;text-decoration:none;">
                                    Login
                                </a>
                            </div>

                        </form>

                    </div>

                </div>

            </div>
        </div>
    </div>
    <footer id="footer" class="footer dark-background">

        <div class="container footer-top">
            <div class="row gy-4">
                <div class="col-lg-4 col-md-6 footer-about">
                    <a href="index.html" class="logo d-flex align-items-center">
                        <span class="sitename">ZenBlog</span>
                    </a>
                    <div class="footer-contact pt-3">
                        <p>A108 Adam Street</p>
                        <p>New York, NY 535022</p>
                        <p class="mt-3"><strong>Phone:</strong> <span>+1 5589 55488 55</span></p>
                        <p><strong>Email:</strong> <span>info@example.com</span></p>
                    </div>
                    <div class="social-links d-flex mt-4">
                        <a href=""><i class="bi bi-twitter-x"></i></a>
                        <a href=""><i class="bi bi-facebook"></i></a>
                        <a href=""><i class="bi bi-instagram"></i></a>
                        <a href=""><i class="bi bi-linkedin"></i></a>
                    </div>
                </div>

                <div class="col-lg-2 col-md-3 footer-links">
                    <h4>Useful Links</h4>
                    <ul>
                        <li><a href="#">Home</a></li>
                        <li><a href="#">About us</a></li>
                        <li><a href="#">Services</a></li>
                        <li><a href="#">Terms of service</a></li>
                        <li><a href="#">Privacy policy</a></li>
                    </ul>
                </div>

                <div class="col-lg-2 col-md-3 footer-links">
                    <h4>Our Services</h4>
                    <ul>
                        <li><a href="#">Web Design</a></li>
                        <li><a href="#">Web Development</a></li>
                        <li><a href="#">Product Management</a></li>
                        <li><a href="#">Marketing</a></li>
                        <li><a href="#">Graphic Design</a></li>
                    </ul>
                </div>

                <div class="col-lg-2 col-md-3 footer-links">
                    <h4>Hic solutasetp</h4>
                    <ul>
                        <li><a href="#">Molestiae accusamus iure</a></li>
                        <li><a href="#">Excepturi dignissimos</a></li>
                        <li><a href="#">Suscipit distinctio</a></li>
                        <li><a href="#">Dilecta</a></li>
                        <li><a href="#">Sit quas consectetur</a></li>
                    </ul>
                </div>

                <div class="col-lg-2 col-md-3 footer-links">
                    <h4>Nobis illum</h4>
                    <ul>
                        <li><a href="#">Ipsam</a></li>
                        <li><a href="#">Laudantium dolorum</a></li>
                        <li><a href="#">Dinera</a></li>
                        <li><a href="#">Trodelas</a></li>
                        <li><a href="#">Flexo</a></li>
                    </ul>
                </div>

            </div>
        </div>

        <div class="container copyright text-center mt-4">
            <p>© <span>Copyright</span> <strong class="px-1 sitename">ZenBlog</strong> <span>All Rights Reserved</span>
            </p>
            <div class="credits">
                <!-- All the links in the footer should remain intact. -->
                <!-- You can delete the links only if you've purchased the pro version. -->
                <!-- Licensing information: https://bootstrapmade.com/license/ -->
                <!-- Purchase the pro version with working PHP/AJAX contact form: [buy-url] -->
                Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a> Distributed by <a
                    href=“https://themewagon.com>ThemeWagon
            </div>
        </div>

    </footer>

    <!-- Scroll Top -->
    <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i
            class="bi bi-arrow-up-short"></i></a>

    <!-- Preloader -->
    <div id="preloader"></div>

    <!-- Vendor JS Files -->
    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/php-email-form/validate.js') }}"></script>
    <script src="{{ asset('assets/vendor/aos/aos.js') }}"></script>
    <script src="{{ asset('assets/vendor/swiper/swiper-bundle.min.js') }}"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- Main JS File -->
    <script src="{{ asset('assets/js/main.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Place the first <script>
        tag in your HTML 's <head> -->
            <script src =
            "https://cdn.tiny.cloud/1/1h1d8a76efrvsatdciuhxdl6iqtb2ruk9491orca22nqlj6k/tinymce/8/tinymce.min.js"
        referrerpolicy = "origin"
        crossorigin = "anonymous" >
    </script>

<!-- Place the following <script>
    and < textarea > tags your HTML 's <body> -->
        <script >
        tinymce.init({
            selector: '.textarea',
            plugins: 'anchor autolink charmap codesample emoticons image link lists media searchreplace table visualblocks wordcount',
            toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | link image media table | align lineheight | numlist bullist indent outdent | emoticons charmap | removeformat',
        });
</script>
    <script>
        function showRegister() {
            document.getElementById('loginForm').style.display = 'none';
            document.getElementById('registerForm').style.display = 'block';

            document.querySelector('.modal-title').innerText = 'Register';
        }

        function showLogin() {
            document.getElementById('registerForm').style.display = 'none';
            document.getElementById('loginForm').style.display = 'block';

            document.querySelector('.modal-title').innerText = 'Login';
        }
        document.getElementById('loginModal')
            .addEventListener('hidden.bs.modal', function() {

                showLogin();
            });

        document.getElementById('registerFormData').addEventListener('submit', function (e) {
            let name = this.name.value.trim();
            let email = this.email.value.trim();
            let password = this.password.value.trim();
            let confirm = this.password_confirmation.value.trim();

            if (name === '') {
                alert('Name is required');
                e.preventDefault();
                return;
            }

            if (email === '') {
                alert('Email is required');
                e.preventDefault();
                return;
            }

            if (!validateEmail(email)) {
                alert('Enter a valid email');
                e.preventDefault();
                return;
            }

            if (password.length < 8) {
                alert('Password must be at least 8 characters');
                e.preventDefault();
                return;
            }

            if (password !== confirm) {
                alert('Passwords do not match');
                e.preventDefault();
                return;
            }
        });


        document.getElementById('loginFormData').addEventListener('submit', function (e) {
            let email = this.email.value.trim();
            let password = this.password.value.trim();

            if (email === '') {
                alert('Email is required');
                e.preventDefault();
                return;
            }

            if (!validateEmail(email)) {
                alert('Enter a valid email');
                e.preventDefault();
                return;
            }

            if (password === '') {
                alert('Password is required');
                e.preventDefault();
                return;
            }
        });


    function validateEmail(email) {
        let pattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return pattern.test(email);
    }
    </script>

    @yield('js')
</body>

</html>
