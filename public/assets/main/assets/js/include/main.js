$(document).ready(function () {
    $('body').on('click', '.btn-remove', function() {
        var id = $(this).data('id');
        Swal.fire({
            title: 'Anda yakin?',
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
                    url: '/cart/remove/' + id,
                    type: 'GET',
                    success: function (result) {
                        Swal.fire(
                            result.title,
                            result.message,
                            result.status
                        )
                        if (result.status == 'success') {
                            $('.render').empty();
                            $('.render').html(result.data);
                        }
                        // location.reload();
                    }
                });
            }
        })
    });

    $('body').on('click', '.btn-checkout', function() {
        var id = $(this).data('id');
        Swal.fire({
            title: 'Anda yakin? Unggah Bukti KTP untuk melanjutkan',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Unggah dan Pesan',
            cancelButtonText: 'Batal',
            input: 'file',
            onBeforeOpen: () => {
                $('.swal2-file').change(function(){
                    var reader = new FileReader();
                    reader.readAsDataURL(this.files[0]);
                })
            },
            inputAttributes: {
                'accept': 'image/*',
                'aria-label': 'Upload your profile picture'
            },
            inputValidator: (value) => {
                return !value && 'Anda belum mengunggah bukti KTP!'
            }
        }).then((file) => {
            if (file.value) {
                var formData = new FormData();
                var file = $('.swal2-file')[0].files[0];
                formData.append('ktp', file);
                formData.append('_token', $('meta[name="csrf-token"]').attr('content'));
                $.ajax({
                    url: '/cart/checkout',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function (result) {
                        Swal.fire(
                            result.title,
                            result.message,
                            result.status
                        )
                        if (result.status == 'success') {
                            let timerInterval
                            Swal.fire({
                                title: result.message,
                                html: 'Anda akan diarahkan ke halaman histori dalam <b></b> milliseconds.',
                                timer: 2000,
                                timerProgressBar: true,
                                didOpen: () => {
                                    Swal.showLoading()
                                    const b = Swal.getHtmlContainer().querySelector('b')
                                    timerInterval = setInterval(() => {
                                        b.textContent = Swal.getTimerLeft()
                                    }, 100)
                                },
                                willClose: () => {
                                    location.href = '/pelanggan/cart/history';
                                    // clearInterval(timerInterval)
                                }
                            })
                        }
                        // location.reload();
                    },
                    error: function() {
                        Swal.fire({ type: 'error', title: 'Oops...', text: 'Something went wrong!' })
                    }
                });
            }
        })
    });
    // $('body').on('click', '.btn-checkout', function() {
    //     var id = $(this).data('id');
    //     Swal.fire({
    //         title: 'Proses Checkout',
    //         text: "Anda yakin ingin melakukan checkout?",
    //         icon: 'warning',
    //         showCancelButton: true,
    //         confirmButtonColor: '#3085d6',
    //         cancelButtonColor: '#d33',
    //         confirmButtonText: 'Ya, checkout!',
    //         cancelButtonText: 'Batal'
    //     }).then((result) => {
    //         if (result.value) {
    //             $.ajax({
    //                 url: '/cart/checkout',
    //                 type: 'POST',
    //                 data: {
    //                     '_token': $('meta[name="csrf-token"]').attr('content'),
    //                 },
    //                 dataType: 'json',
    //                 success: function (result) {
    //                     Swal.fire(
    //                         result.title,
    //                         result.message,
    //                         result.status
    //                     )
    //                     if (result.status == 'success') {
    //                         let timerInterval
    //                         Swal.fire({
    //                             title: result.message,
    //                             html: 'Anda akan diarahkan ke halaman histori dalam <b></b> milliseconds.',
    //                             timer: 2000,
    //                             timerProgressBar: true,
    //                             didOpen: () => {
    //                                 Swal.showLoading()
    //                                 const b = Swal.getHtmlContainer().querySelector('b')
    //                                 timerInterval = setInterval(() => {
    //                                     b.textContent = Swal.getTimerLeft()
    //                                 }, 100)
    //                             },
    //                             willClose: () => {
    //                                 location.href = '/pelanggan/cart/history';
    //                                 // clearInterval(timerInterval)
    //                             }
    //                         })
    //                     } else {
    //                         Swal.fire(
    //                             result.title,
    //                             result.message,
    //                             result.status
    //                         )
    //                     }
    //                     // location.reload();
    //                 }
    //             });
    //         }
    //     })
    // });
});