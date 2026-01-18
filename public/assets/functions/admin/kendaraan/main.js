function dataKendaraan() {
    $.ajax({
        type: "get",
        url: "/admin/kendaraan/render",
        dataType: "json",
        success: function (response) {
            $(".data-rendered").html(response.data);
        },
        error: function (error) {
            console.log("Error", error);
        },
    });
}

function tambahKendaraan() {
    $.ajax({
        type: "get",
        url: "/admin/kendaraan/create",
        dataType: "json",
        success: function (response) {
            $(".data-rendered").html(response.data);
        },
        error: function (error) {
            console.log("Error", error);
        },
    });
}

function ubahKendaraan(id) {
    $.ajax({
        type: "get",
        url: "/admin/kendaraan/edit/"+id,
        dataType: "json",
        success: function (response) {
            $(".data-rendered").html(response.data);
        },
        error: function (error) {
            console.log("Error", error);
        },
    });
}

var rupiah = $("#hargaSewa");
function convertToRupiah(number, prefix) {
    var number_string = number.replace(/[^,\d]/g, "").toString(),
        split = number_string.split(","),
        remaining = split[0].length % 3,
        rupiah = split[0].substr(0, remaining),
        thousand = split[0].substr(remaining).match(/\d{3}/gi);

    if (thousand) {
        separator = remaining ? "." : "";
        rupiah += separator + thousand.join(".");
    }

    rupiah = split[1] != undefined ? rupiah + "," + split[1] : rupiah;
    return prefix == undefined ? rupiah : rupiah ? "Rp. " + rupiah : "";
}

$(document).ready(function () {
    dataKendaraan();

    $("body").on("keyup", '#hargaSewa', function (e) {
        $("#hargaSewa").val(convertToRupiah($(this).val(), "Rp. "))
    });

    // tambah kendaraan
    $('body').on('click', '.btn-add', function(){
        $('.dashboard_header_title').html('<h3>Tambah Data Kendaraan</h3>');
        tambahKendaraan();
    });

    // data kendaraan
    $('body').on('click', '.btn-kendaraan', function(){
        $('.dashboard_header_title').html('<h3>Data Kendaraan</h3>');
        dataKendaraan();
    });

    // edit kendaraan
    $('body').on('click', '.btn-edit', function(){
        $('.dashboard_header_title').html('<h3>Ubah Data Kendaraan</h3>');
        let id = $(this).data('id')
        ubahKendaraan(id);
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
            url: "/admin/kendaraan/store",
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
                dataKendaraan();
            },
            error: function (error) {
                if (error.status == 422) {
                    if (error.responseJSON.errors) {
                        if (error.responseJSON.errors.jenis) {
                            $('#jenis').addClass('is-invalid')
                            $('#jenis').trigger('focus')
                            $('.error-jenis').html(error.responseJSON.errors.jenis)
                        } else {
                            $('#jenis').removeClass('is-invalid')
                            $('.error-jenis').html('')
                        }
                        if (error.responseJSON.errors.kategori) {
                            $('#kategori').addClass('is-invalid')
                            $('#kategori').trigger('focus')
                            $('.error-kategori').html(error.responseJSON.errors.kategori)
                        } else {
                            $('#kategori').removeClass('is-invalid')
                            $('.error-kategori').html('')
                        }
                        if (error.responseJSON.errors.nopol) {
                            $('#nopol').addClass('is-invalid')
                            $('#nopol').trigger('focus')
                            $('.error-nopol').html(error.responseJSON.errors.nopol)
                        } else {
                            $('#nopol').removeClass('is-invalid')
                            $('.error-nopol').html('')
                        }
                        if (error.responseJSON.errors.merek) {
                            $('#merek').addClass('is-invalid')
                            $('#merek').trigger('focus')
                            $('.error-merek').html(error.responseJSON.errors.merek)
                        } else {
                            $('#merek').removeClass('is-invalid')
                            $('.error-merek').html('')
                        }
                        if (error.responseJSON.errors.bahan_bakar) {
                            $('#bahanBakar').addClass('is-invalid')
                            $('#bahanBakar').trigger('focus')
                            $('.error-bahan-bakar').html(error.responseJSON.errors.bahan_bakar)
                        } else {
                            $('#bahanBakar').removeClass('is-invalid')
                            $('.error-bahan-bakar').html('')
                        }
                        if (error.responseJSON.errors.kapasitas) {
                            $('#kapasitas').addClass('is-invalid')
                            $('#kapasitas').trigger('focus')
                            $('.error-kapasitas').html(error.responseJSON.errors.kapasitas)
                        } else {
                            $('#kapasitas').removeClass('is-invalid')
                            $('.error-kapasitas').html('')
                        }
                        if (error.responseJSON.errors.harga_sewa) {
                            $('#hargaSewa').addClass('is-invalid')
                            $('#hargaSewa').trigger('focus')
                            $('.error-harga-sewa').html(error.responseJSON.errors.harga_sewa)
                        } else {
                            $('#hargaSewa').removeClass('is-invalid')
                            $('.error-harga-sewa').html('')
                        }
                        if (error.responseJSON.errors.foto) {
                            $('#foto').addClass('is-invalid')
                            $('#foto').trigger('focus')
                            $('.error-foto').html(error.responseJSON.errors.foto)
                        } else {
                            $('#foto').removeClass('is-invalid')
                            $('.error-foto').html('')
                        }
                        if (error.responseJSON.errors.deskripsi) {
                            $('#deskripsi').addClass('is-invalid')
                            $('#deskripsi').trigger('focus')
                            $('.error-deskripsi').html(error.responseJSON.errors.deskripsi)
                        } else {
                            $('#deskripsi').removeClass('is-invalid')
                            $('.error-deskripsi').html('')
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
            url: "/admin/kendaraan/update",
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
                dataKendaraan();
            },
            error: function (error) {
                if (error.status == 422) {
                    if (error.responseJSON.errors) {
                        if (error.responseJSON.errors.jenis) {
                            $('#jenis').addClass('is-invalid')
                            $('#jenis').trigger('focus')
                            $('.error-jenis').html(error.responseJSON.errors.jenis)
                        } else {
                            $('#jenis').removeClass('is-invalid')
                            $('.error-jenis').html('')
                        }
                        if (error.responseJSON.errors.kategori) {
                            $('#kategori').addClass('is-invalid')
                            $('#kategori').trigger('focus')
                            $('.error-kategori').html(error.responseJSON.errors.kategori)
                        } else {
                            $('#kategori').removeClass('is-invalid')
                            $('.error-kategori').html('')
                        }
                        if (error.responseJSON.errors.nopol) {
                            $('#nopol').addClass('is-invalid')
                            $('#nopol').trigger('focus')
                            $('.error-nopol').html(error.responseJSON.errors.nopol)
                        } else {
                            $('#nopol').removeClass('is-invalid')
                            $('.error-nopol').html('')
                        }
                        if (error.responseJSON.errors.merek) {
                            $('#merek').addClass('is-invalid')
                            $('#merek').trigger('focus')
                            $('.error-merek').html(error.responseJSON.errors.merek)
                        } else {
                            $('#merek').removeClass('is-invalid')
                            $('.error-merek').html('')
                        }
                        if (error.responseJSON.errors.bahan_bakar) {
                            $('#bahanBakar').addClass('is-invalid')
                            $('#bahanBakar').trigger('focus')
                            $('.error-bahan-bakar').html(error.responseJSON.errors.bahan_bakar)
                        } else {
                            $('#bahanBakar').removeClass('is-invalid')
                            $('.error-bahan-bakar').html('')
                        }
                        if (error.responseJSON.errors.kapasitas) {
                            $('#kapasitas').addClass('is-invalid')
                            $('#kapasitas').trigger('focus')
                            $('.error-kapasitas').html(error.responseJSON.errors.kapasitas)
                        } else {
                            $('#kapasitas').removeClass('is-invalid')
                            $('.error-kapasitas').html('')
                        }
                        if (error.responseJSON.errors.harga_sewa) {
                            $('#hargaSewa').addClass('is-invalid')
                            $('#hargaSewa').trigger('focus')
                            $('.error-harga-sewa').html(error.responseJSON.errors.harga_sewa)
                        } else {
                            $('#hargaSewa').removeClass('is-invalid')
                            $('.error-harga-sewa').html('')
                        }
                        if (error.responseJSON.errors.foto) {
                            $('#foto').addClass('is-invalid')
                            $('#foto').trigger('focus')
                            $('.error-foto').html(error.responseJSON.errors.foto)
                        } else {
                            $('#foto').removeClass('is-invalid')
                            $('.error-foto').html('')
                        }
                        if (error.responseJSON.errors.deskripsi) {
                            $('#deskripsi').addClass('is-invalid')
                            $('#deskripsi').trigger('focus')
                            $('.error-deskripsi').html(error.responseJSON.errors.deskripsi)
                        } else {
                            $('#deskripsi').removeClass('is-invalid')
                            $('.error-deskripsi').html('')
                        }
                    }
                }
            }
        });
    });

    // on update image
    $('body').on('click', '.btn-update-image', function (e) {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        let form = $('#formUpdateImage')[0]
        let data = new FormData(form)
        $.ajax({
            type: "POST",
            url: "/admin/kendaraan/update-image",
            data: data,
            processData: false,
            contentType: false,
            cache: false,
            beforeSend: function () {
                $('.btn-update-image').attr('disable', 'disabled')
                $('.btn-update-image').html('<i class="fa fa-spin fa-spinner"></i>')
            },
            complete: function () {
                $('.btn-update-image').removeAttr('disable')
                $('.btn-update-image').html('Simpan')
            },
            success: function (response) {
                Swal.fire({
                    title: response.title,
                    text: response.message,
                    icon: response.status,
                });
                // toastr[response.status](response.message, response.title);
                $('#formUpdateImage').trigger('reset')
                $(".invalid-feedback").html('')
                $('#modalUpdateImage').modal('hide');
                dataKendaraan();
            },
            error: function (error) {
                if (error.status == 422) {
                    if (error.responseJSON.errors) {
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

    $('body').on('click', '.image-update', function(){
        let fotoId = $(this).data('id');
        let kendaraanId = $(this).data('kendaraan');
        let foto = $(this).data('foto');
        
        $('#modalUpdateImage').modal('show');
        $('#formUpdateImage #kendaraanId').val(kendaraanId);
        $('#formUpdateImage #fotoId').val(fotoId);

        $('#formUpdateImage .previous-image').attr('src', assets(foto));
    });

    $('body').on('change', '#foto', function(){
        let foto = this.files[0];
        if(foto != undefined) {
            $('#formUpdateImage .after-image').show();
            let reader = new FileReader();
            reader.onload = function(e){
                $('#formUpdateImage .after-image').attr('src', e.target.result);
            }
            reader.readAsDataURL(foto);
        } else {
            $('#formUpdateImage .after-image').hide();
            $('#formUpdateImage .after-image').attr('src', assets(''));
        }
    });

    // on delete
    $('body').on('click', '.btn-delete', function (e) {
        e.preventDefault();
        let id = $(this).data('id');
        Swal.fire({
            title: 'Apakah anda yakin?',
            text: "Anda tidak dapat mengembalikan data yang sudah dihapus!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, hapus!'
        }).then((result) => {
            if (result.value) {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                $.ajax({
                    type: "POST",
                    url: "/admin/kendaraan/delete",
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
                        Swal.fire({
                            title: response.title,
                            text: response.message,
                            icon: response.status,
                        });
                        // toastr[response.status](response.message, response.title);
                        dataKendaraan();
                    },
                    error: function (error) {
                        Swal.fire({
                            title: error.responseJSON.title,
                            text: error.responseJSON.message,
                            icon: error.responseJSON.status,
                        });
                        // toastr[error.responseJSON.status](error.responseJSON.message, error.responseJSON.title);
                    }
                });
            }
        })
    });

});