<?php

use App\Models\Absensi;
use App\Models\Cuti;
use App\Models\LogLogin;
use App\Models\Peminjaman;
use App\Models\Penghargaan;
use App\Models\Role;
use App\Models\Sanksi;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Http\Request;

function searchAvaibility($array, $key, $val)
{
    foreach ($array as $item)
        if (isset($item[$key]) && $item[$key] == $val)
            return true;
    return false;
}

function searchSupir($key, $val)
{
    foreach (\Cart::session(auth()->user()->id)->getContent() as $k) {
        $data[] = [
            'id_supir' => $k->attributes['id_supir'],
        ];
    }

    return searchAvaibility($data, $key, $val);
}

function carTotalRent($id)
{
    $total = 0;
    $cart = \Cart::session(auth()->user()->id)->getContent()[$id];
    if ($cart->attributes['id_supir'] != 0) {
        $total += ((($cart->quantity * $cart->price) + $cart->attributes['biaya_supir'])* diffDate($cart->attributes['tgl_pinjam'], $cart->attributes['tgl_kembali']));
    } else {
        $total += (($cart->quantity * $cart->price)* diffDate($cart->attributes['tgl_pinjam'], $cart->attributes['tgl_kembali']));
    }

    return convertToRupiah($total);
}

function newTransaction()
{
    $total = Peminjaman::where('status', false)->count();
    return $total;
}

function driverTotal()
{
    $total = 0;
    foreach (\Cart::session(auth()->user()->id)->getContent() as $cart) {
        if ($cart->attributes['id_supir'] != 0) {
            $total++;
        }
    }

    return $total;
}

function cartTotal()
{
    $total = 0;
    foreach (\Cart::session(auth()->user()->id)->getContent() as $cart) {
        // if ($k->attributes['id_supir'] != 0) {
            // $total += (($k->quantity * $k->price)* diffDate($k->attributes['tgl_pinjam'], $k->attributes['tgl_kembali']));
        // }

        if ($cart->attributes['id_supir'] != null) {
            $total += ((($cart->quantity * $cart->price) + $cart->attributes['biaya_supir'])* diffDate($cart->attributes['tgl_pinjam'], $cart->attributes['tgl_kembali']));
        } else {
            $total += (($cart->quantity * $cart->price)* diffDate($cart->attributes['tgl_pinjam'], $cart->attributes['tgl_kembali']));
        }
    }

    return convertToRupiah($total);
}

function cartValid()
{
    $total = 0;
    foreach (\Cart::session(auth()->user()->id)->getContent() as $k) {
        if ($k->attributes['id_supir'] != null) {
            $total++;
        }
    }

    return $total;
}

function cartTotalQuantity()
{
    return \Cart::session(auth()->id())->getContent()->count();
}

function cartList()
{
    return \Cart::session(auth()->id())->getContent();
}

function diffDate($date1, $date2)
{
    $diff = abs(strtotime($date2) - strtotime($date1));
    $years = floor($diff / (365 * 60 * 60 * 24));
    $months = floor(($diff - $years * 365 * 60 * 60 * 24) / (30 * 60 * 60 * 24));
    $days = floor(($diff - $years * 365 * 60 * 60 * 24 - $months * 30 * 60 * 60 * 24) / (60 * 60 * 24));
    return $days+1;
}

function supir($id)
{
    $supir = \App\Models\Supir::find($id);
    return $supir->nama . ';' . $supir->telp;
}

function convertDate($date, $printDate = false)
{
    //explode / pecah tanggal berdasarkan tanda "-"
    $exp = explode("-", $date);

    $day = array(
        1 =>    'Senin',
        'Selasa',
        'Rabu',
        'Kamis',
        'Jumat',
        'Sabtu',
        'Minggu'
    );

    $month = array(
        1 =>   'Januari',
        'Februari',
        'Maret',
        'April',
        'Mei',
        'Juni',
        'Juli',
        'Agustus',
        'September',
        'Oktober',
        'November',
        'Desember'
    );
    // return $exp[2] . ' ' . $month[(int)$exp[1]] . ' ' . $exp[0];

    $split       = explode('-', $date);
    $convertDate = $split[2] . ' ' . $month[(int)$split[1]] . ' ' . $split[0];

    if ($printDate) {
        $num = date('N', strtotime($date));
        return $day[$num] . ', ' . $convertDate;
    }
    return $convertDate;
}

function convertToRupiah($jumlah)
{
    return 'Rp' . number_format($jumlah, 0, '.', '.');
}

function username()
{
    return auth()->user()->nama;
}

function userId()
{
    return auth()->user()->id;
}

function uploadPhotoUser($foto, $nama)
{
    $imageName = $nama . '-' . time() . '.' . $foto->getClientOriginalExtension();
    $path = 'assets/uploads/media/users';
    $foto->move(public_path($path), $imageName);

    $upload = $path . '/' . $imageName;

    return $upload;
}

function uploadDokumen($foto, $nama)
{
    $documentName = $nama . '-' . time() . '.' . $foto->getClientOriginalExtension();
    $path = 'assets/uploads/media/dokumen';
    $foto->move(public_path($path), $documentName);

    $upload = $path . '/' . $documentName;

    return $upload;
}

function uploadDokumenkk($foto, $nama)
{
    $documentName = 'kk_' . $nama . '-' . time() . '.' . $foto->getClientOriginalExtension();
    $path = 'assets/uploads/media/dokumen';
    $foto->move(public_path($path), $documentName);

    $upload = $path . '/' . $documentName;

    return $upload;
}

function uploadDokumenijazah($foto, $nama)
{
    $documentName = 'ijazah_' . $nama . '-' . time() . '.' . $foto->getClientOriginalExtension();
    $path = 'assets/uploads/media/dokumen';
    $foto->move(public_path($path), $documentName);

    $upload = $path . '/' . $documentName;

    return $upload;
}

function uploadDokumenktp($foto, $nama)
{
    $documentName = 'ktp_' . $nama . '-' . time() . '.' . $foto->getClientOriginalExtension();
    $path = 'assets/uploads/media/dokumen';
    $foto->move(public_path($path), $documentName);

    $upload = $path . '/' . $documentName;

    return $upload;
}

function defaultPhoto()
{
    return 'assets/uploads/media/users/blank.png';
}

function stringRandom($length = 7)
{
    $pool = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';

    return substr(str_shuffle(str_repeat($pool, 5)), 0, $length);
}

function tanggalMerah($start, $end)
{
    $start = explode('-', $start);
    $end = explode('-', $end);
    if ($start[1][0] == 0) {
        $bulan = $start[1][1];
    } else {
        $bulan = $start[1];
    }
    $api_libur_nasional = json_decode(file_get_contents("https://api-harilibur.vercel.app/api?month=" . $bulan . "&year=" . $start[0]), true);
    // $date1 = "01-02-2022";
    // $date2 = "28-02-2022";
    $date1 = $start[2] . '-' . $start[1] . '-' . $start[0];
    $date2 = $end[2] . '-' . $end[1] . '-' . $end[0];

    // memecah bagian-bagian dari tanggal $date1
    $pecahTgl1 = explode("-", $date1);
    $diff = abs(strtotime($date2) - strtotime($date1));

    // membaca bagian-bagian dari $date1
    $tgl1 = $pecahTgl1[0];
    $bln1 = $pecahTgl1[1];
    $thn1 = $pecahTgl1[2];

    $hariMinggu = array();

    // counter looping
    $i = 0;

    // counter untuk jumlah hari minggu
    $sum = 0;

    do {
        // mengenerate tanggal berikutnya
        $tanggal = date("d-m-Y", mktime(0, 0, 0, $bln1, $tgl1 + $i, $thn1));
        // cek jika harinya minggu, maka counter $sum bertambah satu, lalu tampilkan tanggalnya
        if (date("w", mktime(0, 0, 0, $bln1, $tgl1 + $i, $thn1)) == 0) {
            $sum++;
            $hariMinggu[] = $tanggal;
            // echo $tanggal."<br>";
        }
        // increment untuk counter looping
        $i++;
    } while ($tanggal != $date2);

    $liburNasional = array();
    foreach ($api_libur_nasional as $value) {
        $liburNasional[] = $value['holiday_date'];
    }

    // jumlah libur nasional dan hari minggu sama
    $count = 0;
    for ($i = 0; $i < count($liburNasional); $i++) {
        if (in_array($liburNasional[$i], $hariMinggu)) {
            $count++;
        }
    }

    // return $date1;
    return (($diff / 60 / 60 / 24) + 1) - $sum - (count($api_libur_nasional) - $count);
}

function dateRange($first, $last, $step = '+1 day', $output_format = 'd-m-Y')
{
    // LIBUR
    $start = explode('-', $first);
    $end = explode('-', $last);
    if ($start[1][0] == 0) {
        $bulan = $start[1][1];
    } else {
        $bulan = $start[1];
    }

    $api_libur_nasional = json_decode(file_get_contents("https://api-harilibur.vercel.app/api?month=" . $bulan . "&year=" . $start[0]), true);

    $libur = array();
    foreach ($api_libur_nasional as $value) {
        $date = date_create($value['holiday_date']);
        $libur[] = date_format($date, "d-m-Y");
    }

    $date1 = $start[2] . '-' . $start[1] . '-' . $start[0];
    $date2 = $end[2] . '-' . $end[1] . '-' . $end[0];

    // memecah bagian-bagian dari tanggal $date1
    $pecahTgl1 = explode("-", $date1);
    $diff = abs(strtotime($date2) - strtotime($date1));

    // membaca bagian-bagian dari $date1
    $tgl1 = $pecahTgl1[0];
    $bln1 = $pecahTgl1[1];
    $thn1 = $pecahTgl1[2];

    // counter looping
    $i = 0;
    // counter untuk jumlah hari minggu
    $sum = 0;
    do {
        // mengenerate tanggal berikutnya
        $tanggal = date("d-m-Y", mktime(0, 0, 0, $bln1, $tgl1 + $i, $thn1));
        // cek jika harinya minggu, maka counter $sum bertambah satu, lalu tampilkan tanggalnya
        if (date("w", mktime(0, 0, 0, $bln1, $tgl1 + $i, $thn1)) == 0) {
            $sum++;
            $libur[] = $tanggal;
            // echo $tanggal."<br>";
        }
        // increment untuk counter looping
        $i++;
    } while ($tanggal != $date2);

    // range date
    $dates = array();
    $current = strtotime($first);
    $last = strtotime($last);

    while ($current <= $last) {

        $dates[] = date($output_format, $current);
        $current = strtotime($step, $current);
    }
    foreach ($libur as $key => $value) {
        $search = array_search($value, $dates);
        unset($dates[$search]);
    }
    // $test = array();
    // foreach ($dates as $key => $value) {
    //     $test[] = explode(',', convertDate($value, true))[0];
    // }
    // return $test;
    return $dates;
}

function jamPulang($tanggal)
{
    // if ($tanggal == null) {
    //     $tanggal = date('Y-m-d');
    // }

    $date = explode(",", convertDate($tanggal, true));
    if ($date[0] == 'Sabtu') {
        $out = '12:00:00';
    } else {
        $out = '14:30:00';
    }

    return $out;
}

function convertToHoursMins($time, $format = '%02d:%02d')
{
    if ($time < 1) {
        return;
    }
    $hours = floor($time / 60);
    $minutes = ($time % 60);
    if ($hours == 0) {
        return $minutes;
    } else {
        return $hours . ' jam ' . $minutes;
    }
    // return sprintf($format, $hours, $minutes);
}

function kodeAbsensi()
{
    $data = LogLogin::whereBetween('tanggal_login', [date('Y-m-d') . ' 00:00:00', date('Y-m-d') . ' 23:59:59'])
        ->where('user_id', userId())
        ->first();

    $absensi = Absensi::where('user_id', userId())
        ->where('tanggal', date('Y-m-d'))
        ->first();
    $count = Absensi::where('user_id', userId())
        ->where('tanggal', date('Y-m-d'))
        ->count();
    if ($count > 0) {
        $dateTimeObject1 = date_create($absensi->jam_masuk);
        $dateTimeObject2 = date_create('07:35:00');


        // diff in minutes
        $diff = date_diff($dateTimeObject1, $dateTimeObject2);
        $minutes = $diff->days * 24 * 60;
        $minutes += $diff->h * 60;
        $minutes += $diff->i;
    }

    $time = DateTime::createFromFormat('H:i:s', '07:35:00');
    $stamp = $time->getTimestamp();

    $html = '<div class="col-4 offset-4 profile">';
    $html .= '<div class="card">';
    $html .= '<div class="card-body">';
    $html .= '<h3 class="card-title text-center">Selamat Datang, ' . auth()->user()->nama . '!</h3>';
    $html .= '<img src="' . asset(auth()->user()->foto) . '" class="img-fluid rounded-circle pt-2 mx-auto d-block" alt="">';

    $html .= '<div class="row">';
    $html .= '<div class="col-4 pt-2">';
    $html .= '<h4 class="card-text">Nama</h4>';
    $html .= '</div>';

    $html .= '<div class="col-8 pt-2">';
    $html .= '<h4 class="card-text">: ' . auth()->user()->nama . '</h4>';
    $html .= '</div>';

    $html .= '<div class="col-4 pt-2">';
    $html .= '<h4 class="card-text">Jabatan</h4>';
    $html .= '</div>';

    $html .= '<div class="col-8 pt-2">';
    $html .= '<h4 class="card-text">: ' . auth()->user()->role->nama . '</h4>';
    $html .= '</div>';

    $html .= '<div class="col-4 pt-2">';
    $html .= '<h4 class="card-text">Kode Absensi</h4>';
    $html .= '</div>';

    $html .= '<div class="col-8 pt-2">';
    $html .= '<h4 class="card-text">: ' . $data->kode_absensi . '</h4>';
    $html .= '</div>';

    $html .= '<div class="col-12 pt-2 profile-button">';
    $html .= '<button class="btn btn-info float-right btn-profile"><span class="fa fa-eye"></span> Profil Lengkap</button>';
    $html .= '</div>';

    if ($count > 0) {
        $html .= '<div class="col-4 pt-2">';
        $html .= '<h4 class="card-text">Status</h4>';
        $html .= '</div>';

        $html .= '<div class="col-8 pt-2">';
        if ($absensi->jam_masuk == null) {
            $html .= '<h4 class="card-text">: -</h4>';
        } else {
            // $stamp;
            if ($absensi->jam_masuk->format('H-i') > date('H:i', $stamp)) {
                $html .= '<h4 class="card-text">: Terlambat ' . convertToHoursMins($minutes) . ' menit</h4>';
            } else {
                $html .= '<h4 class="card-text">: Hadir</h4>';
            }
        }
        $html .= '</div>';
    }

    $html .= '</div>';

    $html .= '</div>';
    $html .= '<div class="card-footer text-center">';
    $html .= '<h5 class="card-text">';
    if ($count > 0) {
        if ($absensi->jam_masuk != null) {
            $html .= '<p class="card-text text-center">Anda sudah melakukan absensi pada tanggal ' . convertDate($absensi->tanggal) . ', pukul ' . $absensi->jam_masuk->format('H:i:s') . '</p>';
        } else {
            $html .= '<p class="card-text text-center">Anda belum melakukan absensi pada tanggal ' . convertDate(date('Y-m-d')) . '</p>';
        }
    } else {
        $html .= '<p class="card-text text-center">Anda belum melakukan absensi pada tanggal ' . convertDate(date('Y-m-d')) . '</p>';
    }
    $html .= '</h5>';
    $html .= '</div>';
    $html .= '</div>';
    $html .= '</div>';

    return $html;
}


function getUserAgent()
{
    $userAgentArray[] = "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/62.0.3202.94 Safari/537.36";
    $userAgentArray[] = "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/63.0.3239.84 Safari/537.36";
    $userAgentArray[] = "Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:57.0) Gecko/20100101 Firefox/57.0";
    $userAgentArray[] = "Mozilla/5.0 (Windows NT 6.1; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/62.0.3202.94 Safari/537.36";
    $userAgentArray[] = "Mozilla/5.0 (Windows NT 6.1; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/63.0.3239.84 Safari/537.36";
    $userAgentArray[] = "Mozilla/5.0 (Macintosh; Intel Mac OS X 10_12_6) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/62.0.3202.94 Safari/537.36";
    $userAgentArray[] = "Mozilla/5.0 (Macintosh; Intel Mac OS X 10_13_1) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/62.0.3202.94 Safari/537.36";
    $userAgentArray[] = "Mozilla/5.0 (Windows NT 6.1; Win64; x64; rv:57.0) Gecko/20100101 Firefox/57.0";
    $userAgentArray[] = "Mozilla/5.0 (Macintosh; Intel Mac OS X 10_13_1) AppleWebKit/604.3.5 (KHTML, like Gecko) Version/11.0.1 Safari/604.3.5";
    $userAgentArray[] = "Mozilla/5.0 (X11; Ubuntu; Linux x86_64; rv:57.0) Gecko/20100101 Firefox/57.0";
    $userAgentArray[] = "Mozilla/5.0 (Macintosh; Intel Mac OS X 10_13_2) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/63.0.3239.84 Safari/537.36";
    $userAgentArray[] = "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/62.0.3202.89 Safari/537.36 OPR/49.0.2725.47";
    $userAgentArray[] = "Mozilla/5.0 (Macintosh; Intel Mac OS X 10_13_2) AppleWebKit/604.4.7 (KHTML, like Gecko) Version/11.0.2 Safari/604.4.7";
    $userAgentArray[] = "Mozilla/5.0 (Macintosh; Intel Mac OS X 10_12_6) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/63.0.3239.84 Safari/537.36";
    $userAgentArray[] = "Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/62.0.3202.94 Safari/537.36";
    $userAgentArray[] = "Mozilla/5.0 (Macintosh; Intel Mac OS X 10.13; rv:57.0) Gecko/20100101 Firefox/57.0";
    $userAgentArray[] = "Mozilla/5.0 (Windows NT 6.1; WOW64; Trident/7.0; rv:11.0) like Gecko";
    $userAgentArray[] = "Mozilla/5.0 (Macintosh; Intel Mac OS X 10_11_6) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/62.0.3202.94 Safari/537.36";
    $userAgentArray[] = "Mozilla/5.0 (Windows NT 6.3; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/62.0.3202.94 Safari/537.36";
    $userAgentArray[] = "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/63.0.3239.108 Safari/537.36";
    $userAgentArray[] = "Mozilla/5.0 (X11; Linux x86_64; rv:57.0) Gecko/20100101 Firefox/57.0";
    $userAgentArray[] = "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/52.0.2743.116 Safari/537.36 Edge/15.15063";
    $userAgentArray[] = "Mozilla/5.0 (Windows NT 6.1) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/62.0.3202.94 Safari/537.36";
    $userAgentArray[] = "Mozilla/5.0 (Macintosh; Intel Mac OS X 10.12; rv:57.0) Gecko/20100101 Firefox/57.0";
    $userAgentArray[] = "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/58.0.3029.110 Safari/537.36 Edge/16.16299";
    $userAgentArray[] = "Mozilla/5.0 (Windows NT 6.3; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/63.0.3239.84 Safari/537.36";
    $userAgentArray[] = "Mozilla/5.0 (Windows NT 6.1) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/63.0.3239.84 Safari/537.36";
    $userAgentArray[] = "Mozilla/5.0 (Macintosh; Intel Mac OS X 10_13_1) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/63.0.3239.84 Safari/537.36";
    $userAgentArray[] = "Mozilla/5.0 (Macintosh; Intel Mac OS X 10_12_6) AppleWebKit/604.4.7 (KHTML, like Gecko) Version/11.0.2 Safari/604.4.7";
    $userAgentArray[] = "Mozilla/5.0 (Macintosh; Intel Mac OS X 10_12_6) AppleWebKit/604.3.5 (KHTML, like Gecko) Version/11.0.1 Safari/604.3.5";
    $userAgentArray[] = "Mozilla/5.0 (X11; Linux x86_64; rv:52.0) Gecko/20100101 Firefox/52.0";
    $userAgentArray[] = "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/61.0.3163.100 Safari/537.36";
    $userAgentArray[] = "Mozilla/5.0 (Windows NT 6.3; Win64; x64; rv:57.0) Gecko/20100101 Firefox/57.0";
    $userAgentArray[] = "Mozilla/5.0 (Macintosh; Intel Mac OS X 10_11_6) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/63.0.3239.84 Safari/537.36";
    $userAgentArray[] = "Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/63.0.3239.84 Safari/537.36";
    $userAgentArray[] = "Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/63.0.3239.108 Safari/537.36";
    $userAgentArray[] = "Mozilla/5.0 (Windows NT 10.0; WOW64; Trident/7.0; rv:11.0) like Gecko";
    $userAgentArray[] = "Mozilla/5.0 (Windows NT 6.1; Win64; x64; rv:52.0) Gecko/20100101 Firefox/52.0";
    $userAgentArray[] = "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/62.0.3202.94 Safari/537.36 OPR/49.0.2725.64";
    $userAgentArray[] = "Mozilla/5.0 (Windows NT 6.1; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/63.0.3239.108 Safari/537.36";
    $userAgentArray[] = "Mozilla/5.0 (Macintosh; Intel Mac OS X 10_13_2) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/62.0.3202.94 Safari/537.36";
    $userAgentArray[] = "Mozilla/5.0 (Windows NT 6.1; rv:57.0) Gecko/20100101 Firefox/57.0";
    $userAgentArray[] = "Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/51.0.2704.106 Safari/537.36";
    $userAgentArray[] = "Mozilla/5.0 (Macintosh; Intel Mac OS X 10_10_5) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/62.0.3202.94 Safari/537.36";
    $userAgentArray[] = "Mozilla/5.0 (Macintosh; Intel Mac OS X 10_11_6) AppleWebKit/604.4.7 (KHTML, like Gecko) Version/11.0.2 Safari/604.4.7";
    $userAgentArray[] = "Mozilla/5.0 (Macintosh; Intel Mac OS X 10.11; rv:57.0) Gecko/20100101 Firefox/57.0";
    $userAgentArray[] = "Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Ubuntu Chromium/62.0.3202.94 Chrome/62.0.3202.94 Safari/537.36";
    $userAgentArray[] = "Mozilla/5.0 (Windows NT 10.0; WOW64; rv:56.0) Gecko/20100101 Firefox/56.0";
    $userAgentArray[] = "Mozilla/5.0 (Windows NT 6.1; WOW64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/62.0.3202.94 Safari/537.36";
    $userAgentArray[] = "Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:58.0) Gecko/20100101 Firefox/58.0";
    $userAgentArray[] = "Mozilla/5.0 (Windows NT 10.0; WOW64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/62.0.3202.94 Safari/537.36";
    $userAgentArray[] = "Mozilla/5.0 (Windows NT 6.1; Trident/7.0; rv:11.0) like Gecko";
    $userAgentArray[] = "Mozilla/5.0 (Windows NT 6.1; WOW64; rv:52.0) Gecko/20100101 Firefox/52.0";
    $userAgentArray[] = "Mozilla/5.0 (compatible; MSIE 9.0; Windows NT 6.1; Trident/5.0;  Trident/5.0)";
    $userAgentArray[] = "Mozilla/5.0 (Windows NT 6.1; rv:52.0) Gecko/20100101 Firefox/52.0";
    $userAgentArray[] = "Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Ubuntu Chromium/63.0.3239.84 Chrome/63.0.3239.84 Safari/537.36";
    $userAgentArray[] = "Mozilla/5.0 (Macintosh; Intel Mac OS X 10_12_6) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/61.0.3163.100 Safari/537.36";
    $userAgentArray[] = "Mozilla/5.0 (Windows NT 6.1; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/61.0.3163.100 Safari/537.36";
    $userAgentArray[] = "Mozilla/5.0 (X11; Fedora; Linux x86_64; rv:57.0) Gecko/20100101 Firefox/57.0";
    $userAgentArray[] = "Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:56.0) Gecko/20100101 Firefox/56.0";
    $userAgentArray[] = "Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/61.0.3163.100 Safari/537.36";
    $userAgentArray[] = "Mozilla/5.0 (Macintosh; Intel Mac OS X 10_13_2) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/63.0.3239.108 Safari/537.36";
    $userAgentArray[] = "Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/62.0.3202.89 Safari/537.36";
    $userAgentArray[] = "Mozilla/5.0 (compatible; MSIE 9.0; Windows NT 6.0; Trident/5.0;  Trident/5.0)";
    $userAgentArray[] = "Mozilla/5.0 (Macintosh; Intel Mac OS X 10_10_5) AppleWebKit/603.3.8 (KHTML, like Gecko) Version/10.1.2 Safari/603.3.8";
    $userAgentArray[] = "Mozilla/5.0 (Windows NT 6.1; WOW64; rv:57.0) Gecko/20100101 Firefox/57.0";
    $userAgentArray[] = "Mozilla/5.0 (Macintosh; Intel Mac OS X 10_12_5) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/62.0.3202.94 Safari/537.36";
    $userAgentArray[] = "Mozilla/5.0 (Macintosh; Intel Mac OS X 10_11_6) AppleWebKit/604.3.5 (KHTML, like Gecko) Version/11.0.1 Safari/604.3.5";
    $userAgentArray[] = "Mozilla/5.0 (Macintosh; Intel Mac OS X 10_12_6) AppleWebKit/603.3.8 (KHTML, like Gecko) Version/10.1.2 Safari/603.3.8";
    $userAgentArray[] = "Mozilla/5.0 (Windows NT 10.0; WOW64; rv:57.0) Gecko/20100101 Firefox/57.0";
    $userAgentArray[] = "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/51.0.2704.79 Safari/537.36 Edge/14.14393";
    $userAgentArray[] = "Mozilla/5.0 (Windows NT 6.1; Win64; x64; rv:56.0) Gecko/20100101 Firefox/56.0";
    $userAgentArray[] = "Mozilla/5.0 (iPad; CPU OS 11_1_2 like Mac OS X) AppleWebKit/604.3.5 (KHTML, like Gecko) Version/11.0 Mobile/15B202 Safari/604.1";
    $userAgentArray[] = "Mozilla/5.0 (Windows NT 10.0; WOW64; Trident/7.0; Touch; rv:11.0) like Gecko";
    $userAgentArray[] = "Mozilla/5.0 (Macintosh; Intel Mac OS X 10.13; rv:58.0) Gecko/20100101 Firefox/58.0";
    $userAgentArray[] = "Mozilla/5.0 (Macintosh; Intel Mac OS X 10_13) AppleWebKit/604.1.38 (KHTML, like Gecko) Version/11.0 Safari/604.1.38";
    $userAgentArray[] = "Mozilla/5.0 (Windows NT 10.0) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/62.0.3202.94 Safari/537.36";
    $userAgentArray[] = "Mozilla/5.0 (X11; CrOS x86_64 9901.77.0) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/62.0.3202.97 Safari/537.36";

    $getArrayKey = array_rand($userAgentArray);
    return $userAgentArray[$getArrayKey];
}

function randomDate($start_date, $end_date)
{
    // Convert to timetamps
    $min = strtotime($start_date);
    $max = strtotime($end_date);

    // Generate random number using above bounds
    $val = rand($min, $max);

    // Convert back to desired date format
    return date('Y-m-d H:i:s', $val);
}

function cutiBelumAcc()
{
    return Cuti::where('validasi', '=', 0)->count();
}

function penghargaan()
{
    return Penghargaan::count();
}

function pegawai()
{
    return User::count();
}

function sanksi()
{
    return Sanksi::count();
}

function cardJabatan()
{
    $role = Role::all();
    $total = [];
    $color = [
        'blue_bg', 'blue_bg', 'blue_bg', 'blue_bg', 'blue_bg',
        'blue_bg', 'blue_bg', 'blue_bg', 'pink_bg', 'blue_bg', 'green_bg', 'parpel_bg',
        'orange_bg', 'blue_bg', 'parpel_bg', 'pink_bg', 'blue_bg', 'green_bg', 'parpel_bg',
        'orange_bg', 'blue_bg',
        'parpel_bg', 'pink_bg', 'blue_bg', 'green_bg', 'parpel_bg',
        'orange_bg', 'blue_bg', 'parpel_bg', 'pink_bg', 'blue_bg', 'green_bg', 'parpel_bg',
        'orange_bg', 'blue_bg', 'parpel_bg', 'pink_bg', 'blue_bg', 'green_bg', 'parpel_bg',
        'orange_bg', 'blue_bg',
    ];
    $results = [];
    foreach ($role as $key => $value) {
        $total[] = User::where('role_id', $value->id)->count();
        $html = '<div class="col-3">';
        $html .= '<div class="card mb-2 nowrap text_white ' . $color[$key] . '">';
        $html .= '<div class="card-header">';
        $html .= '<h4 class="text-white">' . $value->nama . '</h4>';
        $html .= '</div>';
        $html .= '<div class="card-body text-center">';
        $html .= '<h1 class="text-white">' . $total[$key] . '</h1>';
        $html .= '</div>';
        $html .= '<div class="card-footer text-center">';
        $html .= '<a href="javascript:void(0);" class="text-reset btn-detail" data-id="' . $value->id . '" data-jabatan="' . $value->nama . '"><span>Detail <i class="fa fa-arrow-right"></i></span></a>';
        $html .= '</div>';
        $html .= '</div>';
        $html .= '</div>';

        $results[] = $html;
    }
    return $results;
}
