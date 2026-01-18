@extends('templates.master')

@section('pwd', 'Laporan')

@section('css')
<meta name="csrf-token" content="{{ csrf_token() }}">
@endsection

@section('content')
<div class="row printableArea">
    <div class="col-md-12">
        <h3 style="text-align: center">
            <b>Laporan Transaksi {{$start . ' sampai ' . $end}}</b>
        </h3>
        <div class="pull-right text-end">
            <address>
                <p class="m-t-30">
                    <img src="{{asset('assets/img/logo/logo.png')}}" height="100">
                </p>
                <p class="m-t-30">
                    <b>Dicetak oleh :</b>
                    <i class="fa fa-user"></i> {{auth()->user()->nama}}
                </p>
                <p class="m-t-30">
                    <b>Tanggal Laporan :</b>
                    <i class="fa fa-calendar"></i> {{$start . ' sampai ' . $end}}
                </p>
            </address>
        </div>
    </div>
    <div class="col-md-12 mt-4">
        <div class="card">
            <div class="card-body">
                <table class="table table-striped">
                    {{-- <thead> --}}
                        <tr>
                            <th>No</th>
                            <th>Nama Penyewa</th>
                            <th>Merek Mobil</th>
                            <th>Tanggal Sewa</th>
                            <th>Supir</th>
                            <th>Subtotal</th>
                        </tr>
                    {{-- </thead> --}}
                    {{-- <tbody> --}}
                    @php
                        $total = 0;
                    @endphp
                    @foreach ($data as $data)
                    @php
                        $total += $data->peminjaman->subtotal;
                    @endphp
                    <tr>
                        <td>{{$loop->iteration}}</td>
                        <td>{{$data->peminjaman->user->nama}}</td>
                        <td>{{$data->kendaraan->merek}}</td>
                        <td>{{convertDate($data->tgl_pinjam)}}</td>
                        <td>{{$data->id_supir != null ? $data->supir->nama : '-'}}</td>
                        <td>{{convertToRupiah($data->peminjaman->subtotal)}}</td>
                    </tr>
                    @endforeach
                    {{-- </tbody> --}}
                    <tr>
                        <td colspan="5" style="text-align: right;">Sub - Total amount:</td>
                        <td>{{convertToRupiah($total)}}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection