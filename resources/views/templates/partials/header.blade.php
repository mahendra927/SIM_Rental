<div class="container-fluid no-gutters">
    <div class="row">
        <div class="col-lg-12 p-0 ">
            <div class="header_iner d-flex justify-content-between align-items-center">
                <div class="sidebar_icon d-lg-none">
                    <i class="ti-menu"></i>
                </div>
                <div class="serach_field-area">
                    <div class="dashboard_header_title">
                        <h3> @yield('pwd') </h3>
                    </div>
                </div>
                <div class="header_right d-flex justify-content-between align-items-center">
                    <div class="profile_info">
                        <img src="{{asset(auth()->user()->foto)}}" alt="#">
                        <div class="profile_info_iner">
                            <div class="profile_author_name">
                                <p>{{auth()->user()->is_admin == true ? 'Admin' : 'Pelanggan'}} </p>
                                <h5>{{auth()->user()->nama}}</h5>
                            </div>
                            <div class="profile_info_details">
                                <a href="{{route('logout')}}"
                                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">{{__('Log
                                    Out')}}</a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>