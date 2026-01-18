// function dataLaporan(bulan = null, tahun = null) {
//     $.ajax({
//         type: "get",
//         url: "/admin/laporan/render/"+bulan+"/"+tahun,
//         dataType: "json",
//         success: function (response) {
//             $(".data-rendered").html(response.data);
//         },
//         error: function (error) {
//             console.log("Error", error);
//         },
//     });
// }

function dataLaporan(start, end) {
    $.ajax({
        type: "get",
        url: "/admin/laporan/render/"+start+"/"+end,
        dataType: "json",
        success: function (response) {
            $(".data-rendered").html(response.data);
        },
        error: function (error) {
            console.log("Error", error);
        },
    });
}

var d = new Date(),

    n = d.getMonth()+1,

    y = d.getFullYear();

var arrOfMonth = [
    "Januari",
    "Februari",
    "Maret",
    "April",
    "Mei",
    "Juni",
    "Juli",
    "Agustus",
    "September",
    "Oktober",
    "November",
    "Desember"
];

$('#bulan option:eq('+n+')').prop('selected', true);

$('#tahun option[value="'+y+'"]').prop('selected', true);


$(document).ready(function () {
    $('body #start').val(moment().startOf('month').format('YYYY-MM-DD'));
    $('body #end').val(moment().endOf('month').format('YYYY-MM-DD'));
    dataLaporan($('body #start').val(), $('body #end').val());

    $('body').on('click', '.btn-print', function(){
        var start = $("#start").val();
        var end = $("#end").val();
        Swal.fire({
            title: 'Cetak laporan dari tanggal '+$('body #start').val()+' sampai '+$('body #end').val()+' ?',
            text: "Laporan akan dicetak",
            icon: 'success',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Cetak',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.value) {
                var mode = "iframe"; //popup
                var close = mode == "popup";
                var options = {
                    mode: mode,
                    popClose: close,
                    popTitle: 'Sistem Manajemen Rent Car YogaTrans',
                };
                $.ajax({
                    type: "GET",
                    url: "/admin/laporan/cetak/"+start+"/"+end,
                    dataType: "json",
                    success: function (response) {
                        document.title= 'Laporan - ' + new Date().toJSON().slice(0,10).replace(/-/g,'/')
                        $(response.data).find("div.printableArea").printArea(options);
                    }
                });
            }
        })
    });

    $('body').on('change', '#start', function(){
        var start = $(this).val();
        var end = $("#end").val();
        dataLaporan(start, end);
    });

    $('body').on('change', '#end', function(){
        var end = $(this).val();
        var start = $("#start").val();
        dataLaporan(start, end);
    });

    // $("#bulan").change(function () {
    //     var bulan = $(this).val();
    //     var tahun = $("#tahun").val();
    //     dataLaporan(bulan, tahun);
    // });

    // $("#tahun").change(function () {
    //     var bulan = $("#bulan").val();
    //     var tahun = $(this).val();
    //     dataLaporan(bulan, tahun);
    // });
});