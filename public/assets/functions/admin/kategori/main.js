function dataKategori() {
    $.ajax({
        type: "get",
        url: "/admin/kategori/render",
        dataType: "json",
        success: function (response) {
            $(".data-rendered").html(response.data);
        },
        error: function (error) {
            console.log("Error", error);
        },
    });
}

function tambahKategori() {
    $.ajax({
        type: "get",
        url: "/admin/kategori/create",
        dataType: "json",
        success: function (response) {
            $(".data-rendered").html(response.data);
        },
        error: function (error) {
            console.log("Error", error);
        },
    });
}

function ubahKategori(id) {
    $.ajax({
        type: "get",
        url: "/admin/kategori/edit/"+id,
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
    dataKategori();

    // tambah kategori
    $('body').on('click', '.btn-add', function(){
        $('.dashboard_header_title').html('<h3>Tambah Kategori Kendaraan</h3>');
        tambahKategori();
    });

    // data kategori
    $('body').on('click', '.btn-kategori', function(){
        $('.dashboard_header_title').html('<h3>Kategori Kendaraan</h3>');
        dataKategori();
    });

    // edit kategori
    $('body').on('click', '.btn-edit', function(){
        $('.dashboard_header_title').html('<h3>Ubah Kategori Kendaraan</h3>');
        let id = $(this).data('id')
        ubahKategori(id);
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
            url: "/admin/kategori/store",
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
                toastr[response.status](response.message, response.title);
                $('#formAddData').trigger('reset')
                $(".invalid-feedback").html('')
                dataKategori();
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
            url: "/admin/kategori/update",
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
                toastr[response.status](response.message, response.title);
                $('#formUpdate').trigger('reset')
                $(".invalid-feedback").html('')
                dataKategori();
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
                    }
                }
            }
        });
    });

    $('body').on('click', '.btn-change-status', function(){
        let status = $(this).data('status');
        let id = $(this).data('id');
        let title = '';
        let text = '';
        let requestStatus = '';
        if(status == true) {
            title = 'Aktifkan status kategori ini?';
            text = 'aktifkan';
            requestStatus = 1
        } else {
            title = 'Non-aktifkan status kategori ini?';
            text = 'non-aktifkan';
            requestStatus = 0
        }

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
                        url: "/admin/kategori/change-status",
                        data: {
                            id: id,
                            status: requestStatus,
                        },
                    })
                        .done(function (response) {
                            dataKategori();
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

    $('body').on('click', '.btn-delete', function(){
        let id = $(this).data('id');
        let title = 'Hapus kategori ini?';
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
                        url: "/admin/kategori/delete",
                        data: {
                            id: id,
                        },
                    })
                        .done(function (response) {
                            dataKategori();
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