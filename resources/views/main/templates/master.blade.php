
<!DOCTYPE html>
<html lang="en">
	
<!-- Mirrored from demo.kitthemes.com/html/rentnow/cars.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 01 Apr 2022 03:53:37 GMT -->
<head>
		<meta charset="utf-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1">

		<title>Aksara Bali Tour</title>
		<link rel="icon" href="{{asset('assets/img/logo/logo(2).png')}}">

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
		@stack('css')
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

		<!-- Page Title-->
		<div class="rn-page-title">
			<div class="rn-pt-overlayer"></div>
			<div class="container">
				<div class="row">
					<div class="col-lg-12">
						<div class="rn-page-title-inner">
							<h1>YogaTrans Rent Car</h1>
							{{-- <p>Cras eros lorem, rhoncus ac risus sit amet, fringilla ultrices purus.</p> --}}
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- End Page Title-->

		<!-- Cars-->
		<section class="rn-section rn-car-list">
			<div class="container render">
				@yield('content')
			</div>
		</section>
		<!-- End Cars-->

		<!-- Modal -->
		@yield('modal')
		{{-- end modal --}}

		<!-- Site Footer-->
		<footer class="rn-footer">
			<!-- Footer Copyright-->
			<div class="rn-footer-copyright">
				<div class="container">
					<div class="row align-items-center">
						<div class="col-md-6">
							<p>Copyright &copy; YogaTrans Rent Car 2022</p>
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
		<script src="{{asset('assets/main/assets/js/scripts.js')}}"></script>
		<script src="{{asset('assets/functions/main/main.js')}}"></script>
		@stack('scripts')
	</body>

<!-- Mirrored from demo.kitthemes.com/html/rentnow/cars.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 01 Apr 2022 03:53:39 GMT -->
</html>