@extends('main.templates.master')

@push('css')
    <meta name="csrf-token" content="{{ csrf_token() }}">
@endpush

@section('content')
<div class="row">
    @forelse ($cart as $cart)
    <div class="col-lg-12">
        {{-- @if ($cart->attributes['id_supir'] == 0)
        <div class="card">
            <div class="card-header text-center bg-danger">
                <h5 class="text-white">Tidak di proses karena supir tidak ada</h5>
            </div>
        </div>
        @endif --}}
        <div class="rn-cart-item">
            <div class="rn-cart-item-thumb">
                <img class="img-fluid" width="80" src="{{asset(json_decode($cart->associatedModel['kendaraan']['foto'])[0]->foto)}}" alt="Cart Item" srcset="{{asset(json_decode($cart->associatedModel['kendaraan']['foto'])[0]->foto)}} 1x, {{asset(json_decode($cart->associatedModel['kendaraan']['foto'])[0]->foto)}} 2x">
            </div>
            <div class="rn-cart-item-info">
                <div class="rn-cart-item-title-price">
                    <h2>
                        <a href="{{route('detail', $cart->associatedModel['kendaraan']['id'])}}">{{$cart->associatedModel['kendaraan']['merek']}}</a>
                    </h2>
                    <span>{{convertToRupiah($cart->associatedModel['kendaraan']['harga_sewa'])}}</span>
                </div>
                <div class="rn-locations">
                    <div class="rn-pickup-location">
                        <div class="rn-location">Tanggal Sewa</div>
                        <div class="rn-date-n-time">{{convertDate($cart->attributes['tgl_pinjam'])}}</div>
                    </div>
                    <div class="rn-drop-location">
                        <div class="rn-location">Tanggal Kembali</div>
                        <div class="rn-date-n-time">{{convertDate($cart->attributes['tgl_kembali'])}}</div>
                    </div>
                    <div class="rn-drop-location">
                        <div class="rn-location">Lama Sewa</div>
                        <div class="rn-date-n-time">{{diffDate($cart->attributes['tgl_pinjam'], $cart->attributes['tgl_kembali'])}} hari</div>
                    </div>
                </div>
                <div class="rn-car-single-meta">
                    <h5>Keterangan</h5>
                    <label class="rn-extra-service">
                        <span>
                            <i class="rni-car-seat"></i> {{$cart->associatedModel['kendaraan']['kapasitas']}} Orang
                        </span>
                    </label>
                    <label class="rn-extra-service ml-3">
                        <span>
                            <i class="rni-petrol-station"></i> {{$cart->associatedModel['kendaraan']['bahan_bakar']}}
                        </span>
                    </label>
                </div>
                {{-- <div class="rn-car-single-meta">
                    <h5>Tambahan</h5>
                    <label class="rn-extra-service">
                        <span class="rn-extra-service-checkbox-container">
                            <input class="check-driver" type="checkbox" data-id="{{$cart->id}}" {{$cart->attributes['id_supir'] != 0 ? 'checked' : ''}}>
                            <span class="rn-extra-service-checkbox"></span>
                        </span>
                        <span class="rn-extra-service-name">Supir</span>
                        <span class="rn-extra-service-price">+100k/hari</span>
                    </label>
                </div> --}}
                <div class="rn-cart-item-extra mt-3 check-driver">
                    <h3>Tambahan</h3>
                    <label class="rn-extra-service">
                        <span class="rn-extra-service-checkbox-container">
                            <input type="checkbox" data-id="{{$cart->id}}" {{$cart->attributes['id_supir'] != 0 ? 'checked' : ''}}>
                            <span class="rn-extra-service-checkbox"></span>
                        </span>
                        <span class="rn-extra-service-name">Supir</span>
                        <span class="rn-extra-service-price">+100k/hari</span>
                    </label>
                </div>
                {{-- @if ($cart->attributes['id_supir'] != 0)
                <div class="rn-car-single-meta mt-3">
                    <h5>Supir</h5>
                    <label class="rn-extra-service">
                        <span>
                            <i class="fa fa-user"></i> {{explode(';', supir($cart->attributes['id_supir']))[0]}}
                        </span>
                    </label>
                    <label class="rn-extra-service ml-3">
                        <span>
                            <i class="fa fa-phone"></i> {{explode(';', supir($cart->attributes['id_supir']))[1]}}
                        </span>
                    </label>
                </div>
                @endif --}}
            </div>
            <div class="rn-cart-item-actions">
                <div class="rn-cart-total">Total: {{carTotalRent($cart->id)}}</div>
                {{-- <a class="btn btn-main" href="#">Modify</a> --}}
                <button class="btn btn-danger btn-remove float-right" data-id="{{$cart->id}}"><i class="fa fa-trash"></i></button>
            </div>
        </div>
    </div>
    @empty
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header text-center bg-danger">
                <h1 class="text-white">Tidak ada data</h1>
            </div>
        </div>
    </div>
    @endforelse
</div>
@if ($cart->count() > 0)
<div class="row">
    <div class="col-lg-6"></div>
    <div class="col-lg-6">

        <!-- Cart Total-->
        <div class="rn-cart-total-form">
            <h2 class="rn-simple-title">Cart Totals</h2>
            <div class="rn-cart-subtotal"><strong>Subtotal:</strong>
                <span>{{cartTotal()}}</span>
            </div>
            <div class="rn-cart-discount"><strong>Jumlah Kendaraan:</strong>
                <span>{{cartTotalQuantity()}} Kendaraan</span>
            </div>
            <div class="rn-cart-discount"><strong>Jumlah Supir:</strong>
                <span>{{driverTotal()}} Orang</span>
            </div>
            <div class="rn-cart-total"><strong>Total:</strong>
                <span>{{cartTotal()}}</span>
            </div>
            <div class="text-right">
                <input class="btn btn-main btn-checkout btn-lg btn-shadow" type="button" value="Proceed to checkout">
            </div>
        </div>
        <!-- End Cart Total-->

    </div>
</div>
@endif
@endsection

@push('scripts')
<script src="{{asset('assets/main/assets/js/include/main.js')}}"></script>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $(document).ready(function () {
        $('body').one('click', '.check-driver', function () {
            let id = $(this).find('input').data('id');
            let checked = $(this).find('input').prop('checked');
            if (checked) {
                $.ajax({
                    url: "{{route('cart.remove.driver')}}",
                    type: "POST",
                    data: {
                        id: id,
                        _token: "{{csrf_token()}}"
                    },
                    success: function (response) {
                        Swal.fire({
                            title: response.title,
                            text: response.message,
                            icon: response.status,
                            confirmButtonText: 'Ok'
                        })
                        setTimeout(() => {
                            location.reload();
                        }, 1500);
                    }
                });
            } else {
                $.ajax({
                    url: "{{route('cart.add.driver')}}",
                    type: "POST",
                    data: {
                        id: id,
                        _token: "{{csrf_token()}}"
                    },
                    success: function (response) {
                        Swal.fire({
                            title: response.title,
                            text: response.message,
                            icon: response.status,
                            confirmButtonText: 'Ok'
                        })
                        setTimeout(() => {
                            location.reload();
                        }, 1500);
                    }
                });
            }
            // $.ajax({
            //     url: "{{route('cart.add.driver')}}",
            //     type: "POST",
            //     data: {
            //         id: id,
            //         _token: "{{csrf_token()}}"
            //     },
            //     success: function (response) {
            //         if (response.status == 'success') {
            //             Swal.fire({
            //                 title: response.title,
            //                 text: response.message,
            //                 icon: response.status,
            //                 confirmButtonText: 'Ok'
            //             })
            //             setTimeout(() => {
            //                 location.reload();
            //             }, 1000);
            //         } else {
            //             Swal.fire({
            //                 title: 'Gagal!',
            //                 text: 'Tambahkan Supir',
            //                 icon: 'error',
            //                 confirmButtonText: 'Ok'
            //             })
            //         }
            //     }
            // });
            // if (checked) {
            //     $.ajax({
            //         url: "{{route('cart.add.driver')}}",
            //         type: "POST",
            //         data: {
            //             id: id,
            //             _token: "{{csrf_token()}}"
            //         },
            //         success: function (response) {
            //             if (response.status) {
            //                 Swal.fire({
            //                     title: 'Berhasil!',
            //                     text: 'Tambahkan Supir',
            //                     type: 'success',
            //                     confirmButtonText: 'Ok'
            //                 })
            //             } else {
            //                 Swal.fire({
            //                     title: 'Gagal!',
            //                     text: 'Tambahkan Supir',
            //                     type: 'error',
            //                     confirmButtonText: 'Ok'
            //                 })
            //             }
            //         }
            //     });
            // } else {
            //     $.ajax({
            //         url: "{{route('cart.remove.driver')}}",
            //         type: "POST",
            //         data: {
            //             id: id,
            //             _token: "{{csrf_token()}}"
            //         },
            //         success: function (response) {
            //             if (response.status) {
            //                 Swal.fire({
            //                     title: 'Berhasil!',
            //                     text: 'Hapus Supir',
            //                     type: 'success',
            //                     confirmButtonText: 'Ok'
            //                 })
            //             } else {
            //                 Swal.fire({
            //                     title: 'Gagal!',
            //                     text: 'Hapus Supir',
            //                     type: 'error',
            //                     confirmButtonText: 'Ok'
            //                 })
            //             }
            //         }
            //     });
            // }
        });
    });
</script>
@endpush