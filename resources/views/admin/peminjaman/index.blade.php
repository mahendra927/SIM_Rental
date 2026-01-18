@extends('templates.master')

@section('pwd', 'Peminjaman')

@section('css')
<meta name="csrf-token" content="{{ csrf_token() }}">
@endsection

@section('content')
<div class="card data-rendered">
    {{-- data render --}}
</div>
@endsection

@section('script')
<script src="{{asset('assets/functions/admin/peminjaman/main.js')}}"></script>
@endsection