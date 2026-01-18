
<!DOCTYPE html>
<html lang="en">
	
<!-- Mirrored from demo.kitthemes.com/html/rentnow/car-single.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 01 Apr 2022 03:53:40 GMT -->
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>YogaTrans Rent Car</title>
    <link rel="icon" href="{{asset('assets/img/logo/logo.png')}}">
    <!-- Preloader CSS-->
    <style>#preloader:after,#preloader:before{content:"";display:block;left:-1px;top:-1px}#preloader-overlayer,#preloader:after,#preloader:before{position:absolute;height:100%;width:100%}#preloader-overlayer{position:fixed;top:0;left:0;background-color:#112E3B;z-index:999}#preloader{height:40px;width:40px;position:fixed;top:50%;left:50%;margin-top:-20px;margin-left:-20px;z-index:9999}#preloader:before{-webkit-animation:rotation 1s linear infinite;animation:rotation 1s linear infinite;border:2px solid #42DB0C;border-top:2px solid transparent;border-radius:100%}#preloader:after{border:1px solid rgba(255,255,255,.1);border-radius:100%}@media only screen and (min-width:768px){#preloader{height:60px;width:60px;margin-top:-30px;margin-left:-30px}#preloader:before{left:-2px;top:-2px;border-width:2px}}@media only screen and (min-width:1200px){#preloader{height:80px;width:80px;margin-top:-40px;margin-left:-40px}}@-webkit-keyframes rotation{from{-webkit-transform:rotate(0);transform:rotate(0)}to{-webkit-transform:rotate(359deg);transform:rotate(359deg)}}@keyframes rotation{from{-webkit-transform:rotate(0);transform:rotate(0)}to{-webkit-transform:rotate(359deg);transform:rotate(359deg)}}</style>

    <!--
    All CSS Codes Loaded
    Ex: bootstrap, fontawesome, style, etc.
    -->
    <link rel="stylesheet" href="{{asset('assets/main/assets/libs/bootstrap/css/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/main/assets/libs/fontawesome/css/fontawesome-all.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/main/assets/libs/linearicons/linearicons.css')}}">
    <link rel="stylesheet" href="{{asset('assets/main/assets/css/rentnow-icons.css')}}">
    <link rel="stylesheet" href="{{asset('assets/main/assets/libs/flatpickr/flatpickr.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/main/assets/css/magnific-popup.css')}}">
    <link rel="stylesheet" href="{{asset('assets/main/assets/css/style.css')}}">

    <style>
        .fa-stack[data-count]:after{
            position:absolute;
            right:14%;
            top:10%;
            content: attr(data-count);
            font-size:30%;
            padding:.6em;
            border-radius:999px;
            line-height:.75em;
            color: #fff;
            background:rgba(255,0,0,1);
            text-align:center;
            min-width:2em;
            font-weight:bold;
        }
    </style>

</head>
<body class="rn-preloader">
    <div id="preloader"></div>
    <div id="preloader-overlayer"></div>

    <!-- Header-->
    <header class="rn-header">

        <!-- Menubar-->
        <div class="rn-menubar">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-4">
                        <!-- Logo-->
                        <a class="brand-name" {{route('main')}}>
                            <img class="img-fluid" src="{{asset('assets/img/logo/logo_tulisan(2).png')}}" width="150">
                        </a>
                    </div>
                    <div class="col-8">
                        <nav class="rn-navbar-container">

                            <!-- Navbar Toggle Button for Only Tablet and Phone-->
                            <button class="rn-navbar-toggler" id="rn-navbar-toggler">
                                <span class="rn-navbar-toggler-bar"></span>
                                <span class="rn-navbar-toggler-bar"></span>
                                <span class="rn-navbar-toggler-bar"></span>
                            </button>

                            <!-- Main Nav Menu-->
                            <ul class="rn-navbar">
                                <li>
                                    <a href="{{route('main')}}">Home</a>
                                </li>
                                @if (Auth::check())
                                @if (Auth::user()->is_admin == true)
                                <li>
                                    <a href="{{route('admin.dashboard')}}">Admin Panel</a>
                                </li>
                                @endif
                                
                                
                                @if (Auth::user()->is_admin != true)
                                <li class="cart">
                                    <a href="{{route('pelanggan.peminjaman.histori')}}">Histori</a>
                                </li>
                                <li class="cart">
                                    <a href="{{route('cart.index')}}">	
                                        <span class="fa-stack fa-2x has-badge" data-count="{{cartTotalQuantity()}}">
                                            <i class="fa fa-cart-plus fa-4x fa-stack-1x"></i>
                                        </span>
                                    </a>
                                </li>
                                @endif
                                <li>
                                    <a href="{{route('logout')}}"
                                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">{{__('Log
                                        Out')}}</a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST">
                                        @csrf
                                    </form>
                                    {{-- <a href="{{route('login')}}">Logout</a> --}}
                                </li>
                                @endif
                                @guest
                                <li>
                                    <a href="{{route('login')}}">Login</a>
                                </li>
                                @endguest
                            </ul>

                        </nav>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Menubar-->

    </header>
    <!-- End Header-->

    <!-- Single Car Header-->
    <div class="rn-single-car-header">
        <div class="rn-overlayer"></div>
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="rn-car-single-info">
                        <h1>{{$data['merek']}}</h1>
                        {{-- <p>Mauris semper nisl a massa convallis</p> --}}
                    </div>
                    <div class="rn-car-single-meta">
                        <span>
                            <i class="rni-car-seat"></i> {{$data['kapasitas']}} Orang
                        </span>
                        <span>
                            <i class="rni-petrol-station"></i> {{$data['bahan_bakar']}}
                        </span>
                        <span>
                            <i class="rni-car-gear"></i> {{$data['jenis']}}
                        </span>
                    </div>
                    <div class="rn-car-single-price">
                        <span class="rn-car-price-from">Mulai</span>
                        <span class="rn-car-price-format">
                            <span class="rn-car-price-amount">{{$data['harga_sewa']/1000}}K</span>
                            <span class="rn-car-price-per">/hari</span>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Single Car Header-->

    <!-- Single Car Content-->
    <section class="rn-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <p>{!!$data['deskripsi']!!}</p>    
                </div>
                <div class="col-lg-4">

                    <!-- Check Availability-->
                    <div class="rn-small-search-form">
                        <div class="rn-small-search-form-title">
                            <h2>Lihat Ketersediaan</h2>
                        </div>
                        <form id="checkAvailability">
                            <input type="hidden" name="_token" id="csrf-token" value="{{ Session::token() }}" />
                            {{-- <div class="rn-icon-input">
                                <i class="fas fa-map-marker-alt"></i>
                                <input type="text" placeholder="Pickup Location">
                            </div>
                            <div class="rn-icon-input">
                                <i class="fas fa-map-marker-alt"></i>
                                <input type="text" placeholder="Drop Location">
                            </div> --}}
                            <div class="rn-date-time-input">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="rn-icon-input">
                                            <i class="far fa-calendar-alt"></i>
                                            <input type="text" placeholder="Mulai" id="pickup-date">
                                        </div>
                                    </div>
                                    {{-- <div class="col-5">
                                        <div class="rn-icon-input">
                                            <i class="far fa-clock"></i>
                                            <input type="text" placeholder="Time" id="pickup-time">
                                        </div>
                                    </div> --}}
                                </div>
                            </div>
                            <div class="rn-date-time-input">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="rn-icon-input">
                                            <i class="far fa-calendar-alt"></i>
                                            <input type="text" placeholder="Akhir" id="drop-date">
                                        </div>
                                    </div>
                                        {{-- <div class="col-5">
                                            <div class="rn-icon-input">
                                                <i class="far fa-clock"></i>
                                                <input type="text" placeholder="Time" id="drop-time">
                                            </div>
                                        </div> --}}
                                </div>
                            </div>
                            <button class="btn btn-main btn-lg btn-shadow btn-block btn-search" data-id="{{$data['id']}}" type="button">
                                <i class="fas fa-search"></i> Cek Sekarang
                            </button>
                            {{-- @if (Auth::user()->is_admin != true) --}}
                            <button class="btn btn-primary btn-lg btn-shadow btn-block btn-sewa" data-id="{{$data['id']}}" type="button">
                                <i class="fas fa-car"></i> Sewa Sekarang
                            </button>
                            {{-- @endif --}}
                        </form>
                    </div>
                    <!-- End Check Availability-->

                </div>
            </div>

        </div>
    </section>
    <!-- End Single Car Content-->

    <!-- Similar Cars-->
    {{-- <section class="rn-car-list rn-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">

                    <!-- Section Title-->
                    <div class="rn-section-title   ">
                        <h2 class="rn-title">Kategori {{$data['kategori']}}</h2>
                        <p>Daftar mobil yang terkait</p>
                        <span class="rn-title-bg">Similar cars</span>
                    </div>

                </div>
                @forelse ($kendaraan as $kendaraan)
                <div class="col-lg-4 col-md-6">

                    <!-- Car Item-->
                    <div class="rn-car-item">
                        <div class="rn-car-item-thumb">
                            <a href="{{route('detail', $kendaraan['id'])}}" data-id="{{$kendaraan['id']}}" class="car-detail">
                                <img class="img-fluid" src="{{asset($kendaraan['foto'])}}" alt="Toyta Corrola" srcset="{{asset($kendaraan['foto'])}} 1x, {{asset($kendaraan['foto'])}} 2x"/>
                            </a>
                        </div>
                        <div class="rn-car-item-info">
                            <h3>
                                <a href="{{route('detail', $kendaraan['id'])}}" data-id="{{$kendaraan['id']}}" class="car-detail">{{$kendaraan['merek']}}</a>
                            </h3>
                            <p>{{$kendaraan['jenis']}}</p>
                            <div class="rn-car-list-n-price">
                                <ul>
                                    <li>Bahan bakar: {{$kendaraan['bahan_bakar']}}</li>
                                    <li>Kapasitas: {{$kendaraan['kapasitas']}}</li>
                                </ul>
                                <div class="rn-car-price-wrap">
                                    <a class="rn-car-price" href="{{route('detail', $kendaraan['id'])}}" data-id="{{$kendaraan['id']}}" class="car-detail">
                                        <span class="rn-car-price-from">Mulai</span>
                                        <span class="rn-car-price-format">
                                            <span class="rn-car-price-amount">{{$kendaraan['harga_sewa']/1000}} K</span>
                                            <span class="rn-car-price-per">/hari</span>
                                        </span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End Car Item-->

                </div>
                @empty
                    <h3><b>Tidak ada data</b></h3>
                @endforelse
            </div>
        </div>
    </section> --}}
    <!-- End Similar Cars-->

    <!-- Site Footer-->
    <footer class="rn-footer">
        <!-- Footer Copyright-->
        <div class="rn-footer-copyright">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <p>Copyright &copy; YogaTrans Rent Car 2022. All rights reserved.</p>
                    </div>
                    <div class="col-md-6 text-right">
                        <span class="rn-pyament-methods">
                            <span>All rights reserved.</span>
                            {{-- <img src="{{asset('assets/main/assets/images/payments.png')}}" alt="payments" srcset="{{asset('assets/main/assets/images/payments.png 1x')}}, {{asset('assets/main/assets/images/payments@2x.png 2x')}}"> --}}
                        </span>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Footer Copyright-->

    </footer>
    <!-- End Site Footer-->

    <!--
    All JavaScripts Codes Loaded
    Ex: jquery, bootstrap, etc.
    -->
    <script src="{{asset('assets/main/assets/js/jquery.min.js')}}"></script>
    <script src="{{asset('assets/main/assets/js/popper.min.js')}}"></script>
    <script src="{{asset('assets/main/assets/libs/bootstrap/js/bootstrap.min.js')}}"></script>
    <script src="{{asset('assets/main/assets/libs/flatpickr/flatpickr.min.js')}}"></script>
    <script src="{{asset('assets/main/assets/js/starrr.min.js')}}"></script>
    <script src="{{asset('assets/main/assets/js/jquery.magnific-popup.min.js')}}"></script>
    {{-- <script src="{{asset('assets/main/assets/js/scripts.js')}}"></script> --}}
    <script src="{{asset('assets/functions/main/main.js')}}"></script>
    <script src="http://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function () {
            $('.btn-sewa').prop('hidden', true);
            $('.btn-search').click(function () {
                var idKendaraan = $(this).data('id');
                var start = $('#pickup-date').val();
                var end = $('#drop-date').val();
                if (start == '' || end == '') {
                    $('.btn-sewa').prop('hidden', true);
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: 'Tanggal tidak boleh kosong!',
                    })
                } else {
                    $.get("/cek-ketersediaan/"+start+'/'+end+'/'+idKendaraan, function (data) {
                        if(data.status == 'success'){
                            $('.btn-sewa').prop('hidden', false);
                        } else {
                            $('.btn-sewa').prop('hidden', true);
                        }
                        Swal.fire({
                            icon: data.status,
                            title: data.title,
                            text: data.message,
                        })
                    });
                }
            });

            $('.btn-sewa').click(function(){
                var login = '{{Auth::check()}}';
                if(login == '') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: 'Anda harus login terlebih dahulu!',
                    })
                } else {
                    Swal.fire({
                        title: 'Tambah ke daftar sewa?',
                        text: "Anda akan menambahkan kendaraan ini ke daftar sewa anda!",
                        icon: 'success',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Ya, tambahkan!'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                $.ajax({
                                    type: "POST",
                                    url: "/cart/add",
                                    data: {
                                        '_token': $('input[name=_token]').val(),
                                        'id_kendaraan': $('.btn-sewa').data('id'),
                                        'start': $('#pickup-date').val(),
                                        'end': $('#drop-date').val(),
                                    },
                                    dataType: "JSON",
                                    success: function (response) {
                                        if(response.status == 'success'){
                                            var count = $('.cart .has-badge').data('count');
                                            count++;
                                            $('.cart .has-badge').data('count', count);
                                            $('.cart .has-badge').attr('data-count', count);
                                        }
                                        Swal.fire({
                                            icon: response.status,
                                            title: response.title,
                                            text: response.message,
                                        })
                                    }
                                });
                            }
                        })
                }
            })
        });
    </script>

</body>
</html>