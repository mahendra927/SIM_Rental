@extends('templates.master')

@section('pwd', 'Data Kendaraan')

@section('css')
<meta name="csrf-token" content="{{ csrf_token() }}">
@endsection

@section('content')
<div class="card data-rendered">
    {{-- data render --}}
</div>
@endsection

@section('script')
<script src="{{asset('assets/functions/admin/kendaraan/main.js')}}"></script>
<script>
    function assets(url) {
        var url = '{{ url("") }}/' + url;
        return url;
    }
</script>
@endsection