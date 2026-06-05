<!doctype html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg" data-sidebar-image="none" data-preloader="disable" data-theme="default" data-theme-colors="default">
<head>

    <meta charset="utf-8" />
    <title>{{env('APP_NAME')}}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ asset('admin_assets/assets/images/favicon.ico') }}">

    <!-- Layout config Js -->
    <script src="{{ asset('admin_assets/assets/js/layout.js') }}"></script>
    <!-- Bootstrap Css -->
    <link href="{{ asset('admin_assets/assets/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
    <!-- Icons Css -->
    <link href="{{ asset('admin_assets/assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    <!-- App Css-->
    <link href="{{ asset('admin_assets/assets/css/app.min.css') }}" rel="stylesheet" type="text/css" />
    <!-- custom Css-->
    <link href="{{ asset('admin_assets/assets/css/custom.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('admin_assets/assets/css/custom-theme.css') }}" rel="stylesheet" type="text/css" />
    <!-- Toastr CSS (CDN) -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet" type="text/css" />

</head>

<body style="background: #121212;">

    <div class="auth-page-wrapper pt-5">
        <!-- auth page bg -->
        <!--id="auth-particles"-->
        <div class="auth-one-bg-position auth-one-bg">
            <div class="bg-overlay"></div>

            <div class="shape">
                <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 1440 120">
                    <path d="M 0,36 C 144,53.6 432,123.2 720,124 C 1008,124.8 1296,56.8 1440,40L1440 140L0 140z"></path>
                </svg>
            </div>
        </div>

        <!-- auth page content -->
        <div class="auth-page-content">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="text-center mt-sm-5 mb-4 text-white-50">
                            <div>
                                <a href="{{ route('vendor.login') }}" class="d-inline-block auth-logo">
                                    <img src="{{ asset('admin_assets/site_logo.png') }}" alt="{{env('APP_NAME')}}" height="50">
                                </a>
                            </div>
                            <p class="mt-3 fs-15 fw-medium">Welcome Vendor</p>
                        </div>
                    </div>
                </div>
                <!-- end row -->

                <div class="row justify-content-center">
                    <div class="col-md-8 col-lg-6 col-xl-5">
                        <div class="card mt-4 card-bg-fill">

                            <div class="card-body p-4">
                                <div class="text-center mt-2">
                                    <h5 class="text-primary">Welcome Back !</h5>
                                    <p class="text-muted">Sign in to continue to {{env('APP_NAME')}}.</p>
                                </div>
                                <div class="p-2 mt-4">
                                    <form class="form-login" method="post" action="{{ route('vendor.check_login') }}">
                                        @csrf

                                        <div class="mb-3">
                                            <label for="username" class="form-label">User Name</label>
                                            <input type="text" class="form-control" name="username" id="username" placeholder="Enter User Name address">
                                        </div>

                                        <div class="mb-3">
                                            {{--<div class="float-end">
                                                <a href="auth-pass-reset-basic.html" class="text-muted">Forgot password?</a>
                                            </div>--}}
                                            <label class="form-label" for="password-input">Password</label>
                                            <div class="position-relative auth-pass-inputgroup mb-3">
                                                <input type="password" class="form-control pe-5 password-input" placeholder="Enter Password" name="password" id="password-input">
                                                <button class="btn btn-link position-absolute end-0 top-0 text-decoration-none text-muted password-addon material-shadow-none" type="button" id="password-addon"><i class="ri-eye-fill align-middle"></i></button>
                                            </div>
                                        </div>

                                        <div class="form-check mb-3 d-none">
                                            <input class="form-check-input" type="checkbox" value="" id="auth-remember-check" name="remember">
                                            <label class="form-check-label" for="auth-remember-check">Remember me</label>
                                        </div>

                                        <div class="mt-4">
                                            <button class="btn btn-primary w-100" type="submit">Sign In</button>
                                        </div>



                                    </form>
                                </div>
                            </div>
                            <!-- end card body -->
                        </div>
                        <!-- end card -->

                    </div>
                </div>
                <!-- end row -->
            </div>
            <!-- end container -->
        </div>
        <!-- end auth page content -->

        <!-- footer -->
        <footer class="footer">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="text-center">
                            <p class="mb-0 text-muted">&copy;
                                <script>document.write(new Date().getFullYear())</script> {{env('APP_NAME')}}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
        <!-- end Footer -->
    </div>
    <!-- end auth-page-wrapper -->

    <!-- JAVASCRIPT -->
    <script src="{{ asset('admin_assets/assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('admin_assets/assets/libs/simplebar/simplebar.min.js') }}"></script>
    <script src="{{ asset('admin_assets/assets/libs/node-waves/waves.min.js') }}"></script>
    <script src="{{ asset('admin_assets/assets/libs/feather-icons/feather.min.js') }}"></script>
    <script src="{{ asset('admin_assets/assets/js/pages/plugins/lord-icon-2.1.0.js') }}"></script>
    <script src="{{ asset('admin_assets/assets/js/plugins.js') }}"></script>
    <script type='text/javascript' src='https://cdn.jsdelivr.net/npm/toastify-js'></script>
    <script type='text/javascript' src="{{ asset('admin_assets/assets/libs/choices.js/public/assets/scripts/choices.min.js') }}"></script>
    <script type='text/javascript' src="{{ asset('admin_assets/assets/libs/flatpickr/flatpickr.min.js') }}"></script>

    <!-- particles js -->
    <script src="{{ asset('admin_assets/assets/libs/particles.js/particles.js') }}"></script>
    <!-- particles app js -->
    <script src="{{ asset('admin_assets/assets/js/pages/particles.app.js') }}"></script>
    <!-- password-addon init -->
    <script src="{{ asset('admin_assets/assets/js/pages/password-addon.init.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>


    <!-- Toastr JS (CDN) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
        <script>
            // Toaster options
            toastr.options = {
                "closeButton": false,
                "debug": false,
                "newestOnTop": false,
                "progressBar": false,
                "rtl": false,
                "positionClass": "toast-top-right",
                "preventDuplicates": false,
                "onclick": null,
                "showDuration": 300,
                "hideDuration": 1000,
                "timeOut": 2000,
                "extendedTimeOut": 1000,
                "showEasing": "swing",
                "hideEasing": "linear",
                "showMethod": "fadeIn",
                "hideMethod": "fadeOut"
            }

            $(document).ready(function() {
            @if (\Session::has('error') && \Session::get('error') != null)
                toastr["error"]("{{\Session::get('error')}}");
            @endif

            })
            $(".form-login").submit(function(e) {
                e.preventDefault();
                var $form = $(this);
                var formData = new FormData($form[0]);
                $form.find('[type="submit"]').prop("disabled", true).text("Processing..");
                const email = $("#username").val();
                const password = $("#password-input").val();

                if (email == "") {
                    toastr["error"]("Please enter username address");
                    $form.find('[type="submit"]').prop("disabled", false).text("Log In");
                    return false;
                } else if (password == "") {
                    toastr["error"]("Please enter password");
                    $form.find('[type="submit"]').prop("disabled", false).text("Log In");
                    return false;
                }

                $.ajax({
                        type:'POST',
                        url: "{{ route("vendor.check_login")}}",
                        data:{
                            '_token': $('input[name=_token]').val(),
                            'username': $("#username").val(),
                            'password': $("#password-input").val(),
                            'timezone': Intl.DateTimeFormat().resolvedOptions().timeZone
                        },
                        success: function(response) {
                            // console.log(response);
                            if(response.success){
                                toastr["success"](response.message);
                                setTimeout(function(){
                                    // $form.find('[type="submit"]').prop("disabled", false).text("Log In");
                                    window.location.href = "{{ route("vendor.dashboard")}}";
                                }, 500);

                            } else {
                                toastr["error"](response.message);
                                $form.find('[type="submit"]').prop("disabled", false).text("Log In");
                            }
                        }
                    });
            });

        </script>
</body>


<!-- Mirrored from themesbrand.com/velzon/html/master/auth-signin-basic.html -->
</html>
