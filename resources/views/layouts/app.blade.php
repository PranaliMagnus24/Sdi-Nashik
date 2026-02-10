<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="manifest" href="manifest.json">
    <meta name="viewport" content="width=device-width; initial-scale=1; viewport-fit=cover">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate, max-age=0">
    <meta http-equiv="Pragma" content="no-cache">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SDI(Sunni Dawate Islami)</title>
    @php
        $favicon = DB::table('general')->where('ID', 1)->value('favicon') ?? 'logo.png';
    @endphp
    <link rel="icon" href="{{ asset('general/' . $favicon) }}" type="image/x-icon">

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    <!-- Scripts -->
    {{-- @vite(['resources/sass/app.scss', 'resources/js/app.js']) --}}
    <!-----------font awesome---------->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

    <link rel="stylesheet" href="{{ asset('admin/assets/vendor/js-ui/jquery-ui.css')}}">

    <!-- Vendor CSS Files -->
    <link href="{{asset('admin/assets/vendor/bootstrap/css/bootstrap.min.css')}}" rel="stylesheet">
    <link href="{{asset('admin/assets/vendor/bootstrap-icons/bootstrap-icons.css')}}" rel="stylesheet">
    <link href="{{asset('admin/assets/vendor/boxicons/css/boxicons.min.css')}}" rel="stylesheet">
    <link href="{{asset('admin/assets/vendor/quill/quill.snow.css')}}" rel="stylesheet">
    <link href="{{asset('admin/assets/vendor/quill/quill.bubble.css')}}" rel="stylesheet">
    <link href="{{asset('admin/assets/vendor/remixicon/remixicon.css')}}" rel="stylesheet">
    {{--
    <link href="{{asset('admin/assets/vendor/simple-datatables/style.css')}}" rel="stylesheet"> --}}

    <!-- Template Main CSS File -->
    <link href="{{asset('admin/assets/css/style.css')}}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('admin/assets/vendor/select2/bootstrap-select.min.css')}}">
    <link href="{{ asset('admin/assets/vendor/datatables/dataTables.bootstrap5.css') }}" rel="stylesheet">
    <link href="{{ asset('admin/assets/vendor/datatables/rowReorder.dataTables.css') }}" rel="stylesheet">

    <link href="{{ asset('admin/assets/vendor/datatables/responsive.bootstrap5.css') }}" rel="stylesheet">
    <link href="{{ asset('admin/assets/vendor/datatables/buttons.bootstrap5.min.css') }}" rel="stylesheet">

    <script src="{{ asset('admin/assets/vendor/sweet-alert/sweetalert2@11.js')}}"></script>
    <link href="{{ asset('admin/assets/vendor/select2/select2.min.css') }}" rel="stylesheet">


    <style>
        html,
        body {
            height: 100%;
            margin: 0;
            display: flex;
            flex-direction: column;
        }

        #app {
            flex: 1;
        }

        /* .dropdown-submenu .dropdown-menu {
        top: 0;
        left: 100%;
        margin-top: -1px;
        display: none;
        position: absolute;
        z-index: 1050;
    } */
        .dropdown-submenu:hover .dropdown-menu {
            display: block;
        }

        .dropdown-submenu {
            position: relative;
        }

        .dropdown-submenu .dropdown-menu {
            top: 0;
            left: 100%;
            margin-left: 0.1rem;
            margin-right: 0.1rem;
        }
    </style>
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <script>
        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.register('/serviceworker.js')
                .then((reg) => console.log('Service Worker Registered', reg))
                .catch((err) => console.log('Service Worker Not Registered', err));
        }
    </script>
</head>

<body>
    <!-------Falsh success message--------->
    <div>
        @if(session('success'))
        <script>
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-right',
                iconColor: 'white',
                customClass: {
                    popup: 'colored-toast',
                },
                showConfirmButton: false,
                timer: 1900,
                timerProgressBar: true,
            });
            (async () => {
                await Toast.fire({
                    icon: 'success',
                    title: '{{ session('success') }}',
                });
            })();
        </script>
        @endif
    </div>
    <div id="app">
        @include('partials.navbar')
        <main class="py-4">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-12">
                        @auth
                        <div class="card"
                            style="background-color: #fff; border: 1px solid #dee2e6; box-shadow: 0 2px 6px rgba(0,0,0,0.05);">
                            <div class="card-body">
                                @yield('content')
                            </div>
                        </div>
                        @endauth
                        @guest
                        <div>
                            @yield('content')
                        </div>
                        @endguest
                    </div>
                </div>
            </div>
        </main>
    </div>

    @include('partials.footer')

    {{--
    <script src="{{ asset('admin/assets/js/jquery-3.6.0.min.js')}}"></script> --}}
    <script src="{{ asset('admin/assets/js/jquery.min.js')}}"></script>

    <script src="{{ asset('admin/assets/vendor/js-ui/jquery-ui.js')}}"></script>
    <!-- Vendor JS Files -->
    <script src="{{ asset('admin/assets/js/jquery-3.6.0.min.js')}}"></script>
    <script src="{{asset('admin/assets/vendor/apexcharts/apexcharts.min.js')}}"></script>
    <script src="{{asset('admin/assets/vendor/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
    <script src="{{asset('admin/assets/vendor/chart.js/chart.umd.js')}}"></script>
    <script src="{{asset('admin/assets/vendor/echarts/echarts.min.js')}}"></script>
    <script src="{{asset('admin/assets/vendor/quill/quill.js')}}"></script>
    {{--
    <script src="{{asset('admin/assets/vendor/simple-datatables/simple-datatables.js')}}"></script> --}}
    <script src="{{asset('admin/assets/vendor/tinymce/tinymce.min.js')}}"></script>
    <script src="{{asset('admin/assets/vendor/php-email-form/validate.js')}}"></script>

    <!-- Template Main JS File -->
    <script src="{{ asset('admin/assets/vendor/select2/bootstrap-select.min.js')}}"></script>
    <script src="{{ asset('admin/assets/vendor/datatables/dataTables.js') }}"></script>
    <script src="{{ asset('admin/assets/vendor/datatables/dataTables.rowReorder.js') }}"></script>
    <script src="{{ asset('admin/assets/vendor/datatables/rowReorder.dataTables.js') }}"></script>

    <script src="{{ asset('admin/assets/vendor/datatables/dataTables.bootstrap5.js') }}"></script>
    <script src="{{ asset('admin/assets/vendor/datatables/dataTables.responsive.js') }}"></script>
    <script src="{{ asset('admin/assets/vendor/datatables/responsive.bootstrap5.js') }}"></script>

    <!-- Buttons -->
    <script src="{{ asset('admin/assets/vendor/datatables/dataTables.buttons.min.js') }}"></script>
    <script src="{{ asset('admin/assets/vendor/datatables/buttons.bootstrap5.min.js') }}"></script>
    <script src="{{ asset('admin/assets/vendor/datatables/buttons.html5.min.js') }}"></script>
    <script src="{{ asset('admin/assets/vendor/datatables/buttons.print.min.js') }}"></script>
    <!-- Export Dependencies -->
    <script src="{{ asset('admin/assets/vendor/datatables/jszip.min.js') }}"></script>
    <script src="{{ asset('admin/assets/vendor/datatables/pdfmake.min.js') }}"></script>
    <script src="{{ asset('admin/assets/vendor/datatables/vfs_fonts.js') }}"></script>
    <script src="{{ asset('admin/assets/vendor/select2/select2.min.js') }}"></script>

    <script src="{{ asset('admin/assets/js/datalist.js')}}"></script>
    <script src="{{ asset('admin/assets/js/main1.js')}}"></script>
</body>

</html>
