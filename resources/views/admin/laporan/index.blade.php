@extends('templates.master')

@section('pwd', 'Laporan')

@section('css')
<meta name="csrf-token" content="{{ csrf_token() }}">
@endsection

@section('content')
<div class="card">
    <div class="d-flex card-body justify-content-end">
        {{-- <div class="form-group">
            <select name="bulan" id="bulan" class="form-control-lg mr-2">
                <option value="">Pilih bulan...</option>
                @foreach ($bulan as $k => $v)
                    <option value="{{$k}}">{{$v}}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <select name="tahun" id="tahun" class="form-control-lg mr-2">
                <option value="">Pilih tahun...</option>
                @for($i = 2022; $i < 2030; $i++)
                    <option value="{{$i}}">{{$i}}</option>
                @endfor
            </select>
        </div> --}}
        <div class="form-group mr-2">
            <label for="">Tanggal Mulai</label>
            <input type="date" class="form-control" name="start" id="start">
        </div>
        <div class="form-group">
            <label for="">Tanggal Akhir</label>
            <input type="date" class="form-control" name="end" id="end">
        </div>
        <button type="button" class="btn btn-print">
            <span class="fa fa-print"></span> Print
        </button>
    </div>
    <div class="dropdown-divider"></div>
    <div class="card-body data-rendered"></div>
</div>
@endsection

@section('script')
<script src="{{asset('assets/functions/admin/laporan/main.js')}}"></script>
<script src="{{asset('assets/functions/print/main.js')}}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.3/moment.min.js"></script>
@endsection