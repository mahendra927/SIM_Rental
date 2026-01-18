$(document).ready(function () {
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
    
    // $('#bulan option:eq('+n+')').prop('selected', true);
    
    $('#tahun option[value="'+y+'"]').prop('selected', true);
});