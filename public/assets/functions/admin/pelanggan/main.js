function dataPelanggan() {
    $.ajax({
        type: "get",
        url: "/admin/pelanggan/render",
        dataType: "json",
        success: function (response) {
            $(".data-rendered").html(response.data);
        },
        error: function (error) {
            console.log("Error", error);
        },
    });
}

function tambahPelanggan() {
    $.ajax({
        type: "get",
        url: "/admin/pelanggan/create",
        dataType: "json",
        success: function (response) {
            $(".data-rendered").html(response.data);
        },
        error: function (error) {
            console.log("Error", error);
        },
    });
}

function ubahPelanggan(id) {
    $.ajax({
        type: "get",
        url: "/admin/pelanggan/edit/"+id,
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
    dataPelanggan();

    // tambah Supir
    $('body').on('click', '.btn-add', function(){
        $('.dashboard_header_title').html('<h3>Tambah Pelanggan</h3>');
        tambahPelanggan();
    });

    // data pelanggan
    $('body').on('click', '.btn-pelanggan', function(){
        $('.dashboard_header_title').html('<h3>Pelanggan</h3>');
        dataPelanggan();
    });

    // edit pelanggan
    $('body').on('click', '.btn-edit', function(){
        $('.dashboard_header_title').html('<h3>Ubah Pelanggan</h3>');
        let id = $(this).data('id')
        ubahPelanggan(id);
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
            url: "/admin/pelanggan/store",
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
                dataPelanggan();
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
            url: "/admin/pelanggan/update",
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
                dataPelanggan();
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

    // on delete button
    $('body').on('click', '.btn-delete', function (e) {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        let id = $(this).data('id')
        Swal.fire({
            title: 'Apakah anda yakin?',
            text: "Data yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.value) {
                $.ajax({
                    type: "POST",
                    url: "/admin/pelanggan/delete",
                    data: {
                        id: id
                    },
                    beforeSend: function () {
                        $('.btn-delete').attr('disable', 'disabled')
                        $('.btn-delete').html('<i class="fa fa-spin fa-spinner"></i>')
                    },
                    complete: function () {
                        $('.btn-delete').removeAttr('disable')
                        $('.btn-delete').html('Hapus')
                    },
                    success: function (response) {
                        // toastr[response.status](response.message, response.title);
                        Swal.fire({
                            title: response.title,
                            text: response.message,
                            icon: response.status,
                        });
                        dataPelanggan();
                    },
                    error: function (error) {
                        console.log(error);
                    }
                });
            }
        })
    });
});