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
                <div class="rn-cart-total">Total: {{convertToRupiah($cart->associatedModel['kendaraan']['harga_sewa'] * diffDate($cart->attributes['tgl_pinjam'], $cart->attributes['tgl_kembali']))}}</div>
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
            <div class="rn-cart-discount"><strong>Total Kendaraan Valid:</strong>
                <span>{{cartTotalQuantity()}} Kendaraan</span>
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