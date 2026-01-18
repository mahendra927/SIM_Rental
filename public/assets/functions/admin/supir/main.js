function dataSupir() {
    $.ajax({
        type: "get",
        url: "/admin/supir/render",
        dataType: "json",
        success: function (response) {
            $(".data-rendered").html(response.data);
        },
        error: function (error) {
            console.log("Error", error);
        },
    });
}

function tambahSupir() {
    $.ajax({
        type: "get",
        url: "/admin/supir/create",
        dataType: "json",
        success: function (response) {
            $(".data-rendered").html(response.data);
        },
        error: function (error) {
            console.log("Error", error);
        },
    });
}

function ubahSupir(id) {
    $.ajax({
        type: "get",
        url: "/admin/supir/edit/"+id,
        dataType: "json",
        success: function (response) {
            $(".data-rendered").html(response.data);
        },
        error: function (error) {
            console.log("Error", error);
        },
    });
}

$(document).ready(function () {
    dataSupir();

    // tambah Supir
    $('body').on('click', '.btn-add', function(){
        $('.dashboard_header_title').html('<h3>Tambah Supir</h3>');
        tambahSupir();
    });

    // data Supir
    $('body').on('click', '.btn-supir', function(){
        $('.dashboard_header_title').html('<h3>Supir</h3>');
        dataSupir();
    });

    // edit Supir
    $('body').on('click', '.btn-edit', function(){
        $('.dashboard_header_title').html('<h3>Ubah Supir</h3>');
        let id = $(this).data('id')
        ubahSupir(id);
    });

    // on save button
    $('body').on('click', '.btn-save', function (e) {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        let form = $('#formAddData')[0]
        let data = new FormData(form)
        $.ajax({
            type: "POST",
            url: "/admin/supir/store",
            data: data,
            processData: false,
            contentType: false,
            cache: false,
            beforeSend: function () {
                $('.btn-save').attr('disable', 'disabled')
                $('.btn-save').html('<i class="fa fa-spin fa-spinner"></i>')
            },
            complete: function () {
                $('.btn-save').removeAttr('disable')
                $('.btn-save').html('Simpan')
            },
            success: function (response) {
                // toastr[response.status](response.message, response.title);
                Swal.fire({
                    title: response.title,
                    text: response.message,
                    icon: response.status,
                });
                $('#formAddData').trigger('reset')
                $(".invalid-feedback").html('')
                dataSupir();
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
                        if (error.responseJSON.errors.no_ktp) {
                            $('#noktp').addClass('is-invalid')
                            $('#noktp').trigger('focus')
                            $('.error-noktp').html(error.responseJSON.errors.no_ktp)
                        } else {
                            $('#noktp').removeClass('is-invalid')
                            $('.error-noktp').html('')
                        }
                        if (error.responseJSON.errors.no_sim) {
                            $('#nosim').addClass('is-invalid')
                            $('#nosim').trigger('focus')
                            $('.error-nosim').html(error.responseJSON.errors.no_sim)
                        } else {
                            $('#nosim').removeClass('is-invalid')
                            $('.error-nosim').html('')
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
                    }
                }
            }
        });
    });

    // on update button
    $('body').on('click', '.btn-update', function (e) {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        let form = $('#formUpdate')[0]
        let data = new FormData(form)
        $.ajax({
            type: "POST",
            url: "/admin/supir/update",
            data: data,
            processData: false,
            contentType: false,
            cache: false,
            beforeSend: function () {
                $('.btn-update').attr('disable', 'disabled')
                $('.btn-update').html('<i class="fa fa-spin fa-spinner"></i>')
            },
            complete: function () {
                $('.btn-update').removeAttr('disable')
                $('.btn-update').html('Simpan')
            },
            success: function (response) {
                // toastr[response.status](response.message, response.title);
                Swal.fire({
                    title: response.title,
                    text: response.message,
                    icon: response.status,
                });
                $('#formUpdate').trigger('reset')
                $(".invalid-feedback").html('')
                dataSupir();
            },
            error: function (error) {
                if (error.status == 422) {
                    if (error.responseJSON.errors) {
                        if (error.responseJSON.errors) {
                            if (error.responseJSON.errors.nama) {
                                $('#nama').addClass('is-invalid')
                                $('#nama').trigger('focus')
                                $('.error-nama').html(error.responseJSON.errors.nama)
                            } else {
                                $('#nama').removeClass('is-invalid')
                                $('.error-nama').html('')
                            }
                            if (error.responseJSON.errors.no_ktp) {
                                $('#noktp').addClass('is-invalid')
                                $('#noktp').trigger('focus')
                                $('.error-noktp').html(error.responseJSON.errors.no_ktp)
                            } else {
                                $('#noktp').removeClass('is-invalid')
                                $('.error-noktp').html('')
                            }
                            if (error.responseJSON.errors.no_sim) {
                                $('#nosim').addClass('is-invalid')
                                $('#nosim').trigger('focus')
                                $('.error-nosim').html(error.responseJSON.errors.no_sim)
                            } else {
                                $('#nosim').removeClass('is-invalid')
                                $('.error-nosim').html('')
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
                            if (error.responseJSON.errors.status) {
                                $('#status').addClass('is-invalid')
                                $('#status').trigger('focus')
                                $('.error-status').html(error.responseJSON.errors.status)
                            } else {
                                $('#status').removeClass('is-invalid')
                                $('.error-status').html('')
                            }
                        }
                    }
                }
            }
        });
    });

    $('body').on('click', '.btn-delete', function(){
        let id = $(this).data('id');
        let title = 'Hapus supir ini?';
        let text = 'hapus';
        Swal.fire({
            icon: 'warning',
            title: title,
            text: text,
            showCancelButton: true,
            confirmButtonText: "Proses",
            showLoaderOnConfirm: true,
            preConfirm: function () {
                return new Promise(function (resolve) {
                    $.ajaxSetup({
                        headers: {
                            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr(
                                "content"
                            ),
                        },
                    });
                    $.ajax({
                        type: "POST",
                        url: "/admin/supir/delete",
                        data: {
                            id: id,
                        },
                    })
                        .done(function (response) {
                            dataSupir();
                            Swal.fire(
                                response.title,
                                response.message,
                                response.status
                            );
                        })
                        .fail(function () {
                            Swal.fire(
                                response.title,
                                response.message,
                                response.status
                            );
                        });
                });
            },
            allowOutsideClick: false,
        });
    });

});