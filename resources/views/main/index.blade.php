@extends('main.templates.master')

@section('content')
<div class="row">
	@foreach ($data as $kendaraan)
	<div class="col-lg-4 col-md-6">

		<!-- Car Item-->
		<div class="rn-car-item">
			{{-- <div class="rn-car-item-review">
				<div class="fas fa-star"></div> 5.0
			</div> --}}
			<div class="rn-car-item-thumb">
				<a href="{{route('detail', $kendaraan['id'])}}" data-id="{{$kendaraan['id']}}" class="car-detail">
					<img class="img-fluid" src="{{asset($kendaraan['foto'])}}" alt="Black Sedan" srcset="{{asset($kendaraan['foto'])}}, {{asset($kendaraan['foto'])}}" style="height: 300px;"/>
				</a>
			</div>
			<div class="rn-car-item-info">
				<h3>
					<a href="{{route('detail', $kendaraan['id'])}}" data-id="{{$kendaraan['id']}}" class="car-detail">{{$kendaraan['merek']}}</a>
				</h3>
				<p>{{$kendaraan['jenis']}}</p>
				<div class="rn-car-list-n-price">
					<ul>
						<li>Bahan bakar: {{$kendaraan['bahan_bakar']}}</li>
						<li>Kapasitas: {{$kendaraan['kapasitas']}}</li>
						{{-- <li>Intellegimus percurri</li> --}}
					</ul>
					<div class="rn-car-price-wrap">
						<a class="rn-car-price" href="{{route('detail', $kendaraan['id'])}}" data-id="{{$kendaraan['id']}}" class="car-detail">
							<span class="rn-car-price-from">Mulai</span>
							<span class="rn-car-price-format">
								<span class="rn-car-price-amount">{{$kendaraan['harga_sewa']/1000}} K</span>
								<span class="rn-car-price-per">/hari</span>
							</span>
						</a>
					</div>
				</div>
			</div>
		</div>
		<!-- End Car Item-->
	</div>
	@endforeach
</div>

<div class="row">
	<div class="col-lg-3 mx-auto">
		<!-- Cars Pagination-->
		<nav class="rn-pagination rn-pagination-center">
			{{ $data->links() }}
		</nav>
		<!-- End Cars Pagination-->

	</div>
</div>
@endsection

@section('modal')
<div class="modal fade" id="carDetailModal" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">Modal title</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
			</div>
			<div class="modal-body">
				Body
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
				<button type="button" class="btn btn-primary">Save</button>
			</div>
		</div>
	</div>
</div>
@endsection