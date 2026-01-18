function dataPeminjaman() {
    $.ajax({
        type: "get",
        url: "/admin/peminjaman/render",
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
    dataPeminjaman();

    $('body').on('click', '.btn-validasi', function(){
        let status = $(this).data('status');
        let id = $(this).data('id');
        let title = '';
        let text = '';
        let requestStatus = '';
        if(status == true) {
            title = 'Aktifkan status pembayaran ini?';
            text = 'aktifkan';
            requestStatus = 1
        } else {
            title = 'Non-aktifkan status pembayaran ini?';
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
                        url: "/admin/peminjaman/change-status-pembayaran",
                        data: {
                            id: id,
                            status: requestStatus,
                        },
                    })
                        .done(function (response) {
                            dataPeminjaman();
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

    $('body').on('click', '.btn-detail', function(){
        let id = $(this).data('id');
        $('.table-detail tbody').empty();
        $('#modalDetail').modal('show');
        $.ajax({
            type: "get",
            url: "/admin/peminjaman/detail-peminjaman/" + id,
            dataType: "json",
            success: function (result) {
                $.each(result, function (index, value) { 
                    let tr = '<tr>' +
                                '<td>' + value['no'] + '</td>' +
                                '<td>' + value['merek'] + '</td>' +
                                '<td>' + value['tgl_pinjam'] + '</td>' +
                                '<td>' + value['tgl_kembali'] + '</td>' +
                                '<td>' + value['supir'] + '</td>' +
                            '</tr>';
                    $('.table-detail tbody').append(tr);
                });
            },
            error: function (error) {
                console.log("Error", error);
            },
        });
    });

    $('body').on('click', '.btn-kembali', function(){
        let status = $(this).data('status');
        let id = $(this).data('id');
        let title = '';
        let text = '';
        let requestStatus = '';
        if(status == true) {
            title = 'Proses pengembalian?';
            text = 'proses';
            requestStatus = 1
        } else {
            title = 'Batalkan [roses pengembalian?';
            text = 'proses';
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
                        url: "/admin/pengembalian/change-status-pengembalian",
                        data: {
                            id: id,
                            status: requestStatus,
                        },
                    })
                        .done(function (response) {
                            dataPeminjaman();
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