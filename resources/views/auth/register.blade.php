<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    {{-- <link rel="apple-touch-icon" sizes="76x76"
        href="https://demos.creative-tim.com/material-dashboard-pro/assets/img/apple-icon.png">
    <link rel="icon" type="image/png"
        href="{{asset('assets/img/logo/lpd_metra.png')}}"> --}}
    <title>
        Login Sistem - Rental YogaTrans
    </title>
    <!--     Fonts and icons     -->
    <link rel="stylesheet" type="text/css"
        href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700,900|Roboto+Slab:400,700" />
    <!-- Nucleo Icons -->
    <link href="https://demos.creative-tim.com/material-dashboard-pro/assets/css/nucleo-icons.css" rel="stylesheet" />
    <link href="https://demos.creative-tim.com/material-dashboard-pro/assets/css/nucleo-svg.css" rel="stylesheet" />
    <!-- Font Awesome Icons -->
    <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
    <!-- Material Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">
    <!-- CSS Files -->
    <link id="pagestyle" href="{{asset('assets/css/login-dashboard.css')}}" rel="stylesheet" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{asset('assets/img/logo/logo.png')}}">
</head>

<body class="bg-gray-200">
    <main class="main-content  mt-0">
        <div class="page-header align-items-start min-vh-100"
            style="background-image: url('{{asset('assets/img/logo/front1.jpg')}}');">
            <span class="mask bg-gradient-dark opacity-6"></span>
            <div class="container my-auto">
                <div class="row">
                    <div class="col-lg-7 col-md-8 col-12 mx-auto">
                        <div class="card z-index-0 fadeIn3 fadeInBottom">
                            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                                <div class="bg-gradient-primary shadow-primary border-radius-lg py-3 pe-1">
                                    <h4 class="text-white font-weight-bolder text-center mt-2 mb-0">Sign In</h4>
                                    {{-- <div class="row mt-3"> --}}
                                        <img src="{{asset('assets/img/logo/logo.png')}}" style="width: 250px; display: block; margin-left: auto; margin-right: auto;">
                                        <div class="text-center ms-auto text-white mt-2">
                                            Aplikasi Manajemen Rental Mobil<br>YogaTrans Berbasis Website
                                        </div>
                                    {{-- </div> --}}
                                </div>
                            </div>
                            <div class="card-body">
                                <form role="form" class="text-start" id="formRegister">
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="input-group input-group-outline my-3">
                                                <label class="form-label">Nama</label>
                                                <input type="text" class="form-control form-input-bg"
                                                    id="nama" name="nama" autocomplete="off" />
                                                <div class="invalid-feedback error-nama"></div>
                                            </div>
                                            <div class="input-group input-group-outline my-3">
                                                <label class="form-label">Tempat Lahir</label>
                                                <input type="text" class="form-control form-input-bg"
                                                    id="tempatLahir" name="tempat_lahir" autocomplete="off" />
                                                <div class="invalid-feedback error-tempat-lahir"></div>
                                            </div>
                                            <div class="input-group input-group-outline my-3">
                                                {{-- <label class="form-label">Tanggal Lahir</label> --}}
                                                <input type="date" class="form-control form-input-bg"
                                                    id="tanggalLahir" name="tanggal_lahir" autocomplete="off" />
                                                <div class="invalid-feedback error-tanggal-lahir"></div>
                                            </div>
                                            <div class="input-group input-group-outline my-3">
                                                {{-- <label class="form-label">Jenis Kelamin</label> --}}
                                                <select name="jenis_kelamin" id="jenisKelamin" class="form-control form-input-bg">
                                                    <option value="">Pilih Jenis Kelamin</option>
                                                    <option value="1">Laki - Laki</option>
                                                    <option value="0">Perempuan</option>
                                                </select>
                                                <div class="invalid-feedback error-tanggal-lahir"></div>
                                            </div>
                                            <div class="input-group input-group-outline my-3">
                                                {{-- <label class="form-label">Foto</label> --}}
                                                <input type="file" class="form-control form-input-bg"
                                                    id="foto" name="foto" autocomplete="off" />
                                                <div class="invalid-feedback error-foto"></div>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="input-group input-group-outline my-3">
                                                <label class="form-label">Alamat</label>
                                                <input type="text" class="form-control form-input-bg"
                                                    id="alamat" name="alamat" autocomplete="off" />
                                                <div class="invalid-feedback error-alamat"></div>
                                            </div>
                                            <div class="input-group input-group-outline my-3">
                                                <label class="form-label">No. Hp</label>
                                                <input type="text" class="form-control form-input-bg"
                                                    id="telp" name="telp" autocomplete="off" />
                                                <div class="invalid-feedback error-telp"></div>
                                            </div>
                                            <div class="input-group input-group-outline my-3">
                                                <label class="form-label">Username</label>
                                                <input type="username" class="form-control form-input-bg"
                                                    id="username" name="username" autocomplete="off" />
                                                <div class="invalid-feedback error-username"></div>
                                            </div>
                                            <div class="input-group input-group-outline mb-3">
                                                <label class="form-label">Password</label>
                                                <input type="password" class="form-control form-input-bg"
                                                    id="password" name="password" autocomplete="off" />
                                                    <div class="invalid-feedback error-password"></div>
                                            </div>
                                            <div class="input-group input-group-outline mb-3">
                                                <label class="form-label">Re-Password</label>
                                                <input type="password" class="form-control form-input-bg"
                                                    id="passwordConfirmation" name="password_confirmation" autocomplete="off" />
                                                    <div class="invalid-feedback error-password-confirmation"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="text-end" style="font-size: 0.8em">
                                        <a href="{{route('login')}}">Sudah punya akun, Login?</a>
                                    </d>
                                    <div class="text-center">
                                        <button type="button" class="btn bg-gradient-primary w-100 my-4 mb-2 btn-register">Sign
                                            up</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- jquery slim -->
    <script src="{{asset('assets/js/jquery-3.4.1.min.js')}}"></script>
    <!--   Core JS Files   -->
    <script src="https://demos.creative-tim.com/material-dashboard-pro/assets/js/core/popper.min.js"></script>
    <script src="https://demos.creative-tim.com/material-dashboard-pro/assets/js/core/bootstrap.min.js"></script>
    <script src="https://demos.creative-tim.com/material-dashboard-pro/assets/js/plugins/perfect-scrollbar.min.js">
    </script>
    <script src="https://demos.creative-tim.com/material-dashboard-pro/assets/js/plugins/smooth-scrollbar.min.js">
    </script>
    <!-- Kanban scripts -->
    <script src="https://demos.creative-tim.com/material-dashboard-pro/assets/js/plugins/dragula/dragula.min.js">
    </script>
    <script src="https://demos.creative-tim.com/material-dashboard-pro/assets/js/plugins/jkanban/jkanban.js"></script>

    <!-- Github buttons -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>
    <!-- Control Center for Material Dashboard: parallax effects, scripts for the example pages etc -->
    <script src="https://demos.creative-tim.com/material-dashboard-pro/assets/js/material-dashboard.min.js?v=3.0.2">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.2.1/dist/sweetalert2.all.min.js"></script>
    <script>
        $(document).ready(function () {
            $('.btn-register').click(function() {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                let form = $('#formRegister')[0]
                let data = new FormData(form)
                $.ajax({
                    type: "POST",
                    url: "{{route('register.proses')}}",
                    data: data,
                    processData: false,
                    contentType: false,
                    cache: false,
                    beforeSend: function () {
                        $('.btn-register').attr('disable', 'disabled')
                        $('.btn-register').html('<i class="fa fa-spin fa-spinner"></i>')
                    },
                    complete: function () {
                        $('.btn-register').removeAttr('disable')
                        $('.btn-register').html('Simpan')
                    },
                    success: function (response) {
                        Swal.fire({
                            title: response.title,
                            text: response.message,
                            icon: response.status,
                        });
                        if(response.status == 'success') {
                            setTimeout(() => {
                                window.location.href = "{{route('login')}}"
                            }, 2000);
                        }
                    },
                    error: function (error) {
                        if (error.status == 422) {
                            if (error.responseJSON.errors) {
                                if (error.responseJSON.errors.nama) {
                                    $('#nama').addClass('is-invalid')
                                    $('#nama').trigger('focus')
                                    $('.error-nama').html(error.responseJSON.errors.nama)
                                } else {
                                    $('#nama').removeClass('is-invalid')
                                    $('.error-nama').html('')
                                }
                                if (error.responseJSON.errors.tempat_lahir) {
                                    $('#tempatLahir').addClass('is-invalid')
                                    $('#tempatLahir').trigger('focus')
                                    $('.error-tempat-lahir').html(error.responseJSON.errors.tempat_lahir)
                                } else {
                                    $('#tempatLahir').removeClass('is-invalid')
                                    $('.error-tempat-lahir').html('')
                                }
                                if (error.responseJSON.errors.tanggal_lahir) {
                                    $('#tanggalLahir').addClass('is-invalid')
                                    $('#tanggalLahir').trigger('focus')
                                    $('.error-tanggal-lahir').html(error.responseJSON.errors.tanggal_lahir)
                                } else {
                                    $('#tanggalLahir').removeClass('is-invalid')
                                    $('.error-tanggal-lahir').html('')
                                }
                                if (error.responseJSON.errors.jenis_kelamin) {
                                    $('#jenisKelamin').addClass('is-invalid')
                                    $('#jenisKelamin').trigger('focus')
                                    $('.error-jenis-kelamin').html(error.responseJSON.errors.jenis_kelamin)
                                } else {
                                    $('#jenisKelamin').removeClass('is-invalid')
                                    $('.error-jenis-kelamin').html('')
                                }
                                if (error.responseJSON.errors.telp) {
                                    $('#telp').addClass('is-invalid')
                                    $('#telp').trigger('focus')
                                    $('.error-telp').html(error.responseJSON.errors.telp)
                                } else {
                                    $('#telp').removeClass('is-invalid')
                                    $('.error-telp').html('')
                                }
                                if (error.responseJSON.errors.alamat) {
                                    $('#alamat').addClass('is-invalid')
                                    $('#alamat').trigger('focus')
                                    $('.error-alamat').html(error.responseJSON.errors.alamat)
                                } else {
                                    $('#alamat').removeClass('is-invalid')
                                    $('.error-alamat').html('')
                                }
                                if (error.responseJSON.errors.foto) {
                                    $('#foto').addClass('is-invalid')
                                    $('#foto').trigger('focus')
                                    $('.error-foto').html(error.responseJSON.errors.foto)
                                } else {
                                    $('#foto').removeClass('is-invalid')
                                    $('.error-foto').html('')
                                }
                                if (error.responseJSON.errors.username) {
                                    $('#username').addClass('is-invalid')
                                    $('#username').trigger('focus')
                                    $('.error-username').html(error.responseJSON.errors.username)
                                } else {
                                    $('#username').removeClass('is-invalid')
                                    $('.error-username').html('')
                                }
                                if (error.responseJSON.errors.password) {
                                    $('#password').addClass('is-invalid')
                                    $('#password').trigger('focus')
                                    $('.error-password').html(error.responseJSON.errors.password)
                                } else {
                                    $('#password').removeClass('is-invalid')
                                    $('.error-password').html('')
                                }
                                if (error.responseJSON.errors.password_confirmation) {
                                    $('#passwordConfirmation').addClass('is-invalid')
                                    $('#passwordConfirmation').trigger('focus')
                                    $('.error-password-confirmation').html(error.responseJSON.errors.password_confirmation)
                                } else {
                                    $('#passwordConfirmation').removeClass('is-invalid')
                                    $('.error-password-confirmation').html('')
                                }
                            }
                        }
                    }
                });
            });
        });
    </script>
</body>

</html>

