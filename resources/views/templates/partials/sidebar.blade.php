<nav class="sidebar">
    <div class="logo d-flex justify-content-between">
        <a href="{{auth()->user()->is_admin == true ? route('admin.dashboard') : route('main')}}">
            <img src="{{asset('assets/img/logo/logo(2).png')}}" alt="">
        </a>
        <div class="sidebar_close_icon d-lg-none">
            <i class="ti-close"></i>
        </div>
    </div>
    <ul id="sidebar_menu">
        @can('isAdmin')
        <li class="{{Request::is('admin') ? 'mm-active' : ''}}">
            <a href="{{route('admin.dashboard')}}" aria-expanded="false">
                <img src="{{asset('assets/img/menu-icon/dashboard.svg')}}" alt="">
                <span>Dashboard</span>
            </a>
        </li>
        <li class="{{Request::is('admin/kategori') ? 'mm-active' : ''}}">
            <a href="{{route('admin.kategori.index')}}" aria-expanded="false">
                <img src="{{asset('assets/img/menu-icon/2.svg')}}" alt="">
                <span>Kategori</span>
            </a>
        </li>
        <li class="{{Request::is('admin/kendaraan') ? 'mm-active' : ''}}">
            <a href="{{route('admin.kendaraan.index')}}" aria-expanded="false">
                <img src="{{asset('assets/img/menu-icon/3.svg')}}" alt="">
                <span>Kendaraan</span>
            </a>
        </li>
        <li class="{{Request::is('admin/supir') ? 'mm-active' : ''}}">
            <a href="{{route('admin.supir.index')}}" aria-expanded="false">
                <img src="{{asset('assets/img/menu-icon/4.svg')}}" alt="">
                <span>Supir</span>
            </a>
        </li>
        <li class="{{Request::is('admin/pelanggan') ? 'mm-active' : ''}}">
            <a href="{{route('admin.pelanggan.index')}}" aria-expanded="false">
                <img src="{{asset('assets/img/menu-icon/6.svg')}}" alt="">
                <span>Pelanggan</span>
            </a>
        </li>
        <li class="{{Request::is('admin/peminjaman') ? 'mm-active' : ''}}">
            <a href="{{route('admin.peminjaman.index')}}" aria-expanded="false">
                <img src="{{asset('assets/img/menu-icon/5.svg')}}" alt="">
                @if (newTransaction() > 0)
                <span>Peminjaman <span class="badge badge-pill badge-danger" style="font-size: 13; vertical-align: middle; margin-top: -20px;">{{newTransaction()}}</span></span>
                @else
                <span>Peminjaman</span>
                @endif
            </a>
        </li>
        <li class="{{Request::is('admin/laporan') ? 'mm-active' : ''}}">
            <a href="{{route('admin.laporan.index')}}" aria-expanded="false">
                <img src="{{asset('assets/img/menu-icon/7.svg')}}" alt="">
                <span>Laporan</span>
            </a>
        </li>
        @endcan
        @cannot('isAdmin')
        <li class="{{Request::is('/') ? 'mm-active' : ''}}">
            <a href="{{route('main')}}" aria-expanded="false">
                <img src="{{asset('assets/img/menu-icon/dashboard.svg')}}" alt="">
                <span>Dashboard</span>
            </a>
        </li>
        <li class="{{Request::is('pelanggan/cart/history') ? 'mm-active' : ''}}">
            <a href="{{route('pelanggan.peminjaman.histori')}}" aria-expanded="false">
                <img src="{{asset('assets/img/menu-icon/5.svg')}}" alt="">
                <span>Histori Peminjaman</span>
            </a>
        </li>
        @endcannot
    </ul>

</nav>
