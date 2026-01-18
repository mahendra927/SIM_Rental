<!DOCTYPE html>
<html lang="zxx">

<meta http-equiv="content-type" content="text/html;charset=UTF-8" /><!-- /Added by HTTrack -->

@include('templates.partials.head')

<body class="crm_body_bg">

    <!-- sidebar  -->
    @include('templates.partials.sidebar')
    <!--/ sidebar  -->


    <section class="main_content dashboard_part">
        <!-- menu  -->
        @include('templates.partials.header')
        <!--/ menu  -->
        <div class="main_content_iner ">
            <div class="container-fluid p-0 sm_padding_15px">
                <div class="row justify-content-center">
                    <div class="col-12">
                        @yield('content')
                        @yield('modal')
                    </div>
                </div>
            </div>
        </div>

        <!-- footer part -->
        @include('templates.partials.footer')
    </section>
    <!-- main content part end -->

    <!-- footer  -->
    @include('templates.partials.script')
</body>

<!-- Mirrored from demo.dashboardpack.com/directory-html/ by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 05 Jan 2022 16:28:51 GMT -->

</html>