@extends('templates.master')

@section('pwd', 'Peminjaman')

@section('css')
<meta name="csrf-token" content="{{ csrf_token() }}">
@endsection

@section('content')
<div class="card data-rendered">
    <div class="card-body ">
        <table class="table table-hover table-striped" id="tablePeminjaman">
            <thead>
                <th>No</th>
                <th>Nama</th>
                <th>Subtotal</th>
                <th>Status Pembayaran</th>
                <th>Status Peminjaman</th>
                <th>Status Pengembalian</th>
                <th>Aksi</th>
            </thead>
            <tbody>
                @foreach ($peminjaman as $peminjaman)
                <tr>
                    <td>{{$loop->iteration}}</td>
                    <td>{{$peminjaman->user->nama}}</td>
                    <td>{{convertToRupiah($peminjaman->subtotal)}}</td>
                    <td>
                        @if ($peminjaman->transaksi->status == 0)
                        <span class="badge badge-warning">Belum Lunas</span>
                            {{-- <button class="btn btn-validasi btn-primary" data-id="{{$peminjaman->id}}" data-status="1"><i class="fa fa-check-circle" aria-hidden="true"></i> Validasi</button> --}}
                        @else
                        <span class="badge badge-success">Lunas</span>
                            {{-- <button class="btn btn-validasi btn-danger" data-id="{{$peminjaman->id}}" data-status="0"><i class="fa fa-ban" aria-hidden="true"></i> Batalkan</button> --}}
                        @endif
                    </td>
                    <td>
                        @if ($peminjaman->status == 0)
                        <span class="badge badge-warning">Pending</span>
                        @else
                        <span class="badge badge-success">Berhasil</span>
                        @endif
                    </td>
                    <td>
                        @if ($peminjaman->status == 1)
                        @if ($peminjaman->pengembalian->status == 1)
                        <span class="badge badge-success">Sudah Dikembalikan</span>
                        @else
                        <span class="badge badge-warning">Belum Dikembalikan</span>
                        @endif
                        @else
                        <span class="badge badge-danger">Pembayaran belum di validasi</span>
                        @endif
                    </td>
                    <td>
                        <button class="btn btn-success mr-2 btn-round btn-detail" data-id="{{$peminjaman->id}}"><i
                                class="fa fa-eye fa-1x" aria-hidden="true"></i></button>
                        @if ($peminjaman->transaksi->bukti_pembayaran == null)
                        <button class="btn btn-primary mr-2 btn-round btn-unggah" data-id="{{$peminjaman->transaksi->id}}"><i
                            class="fa fa-upload fa-1x" aria-hidden="true"></i> Unggah Bukti</button>
                        @else
                        <a href="{{asset($peminjaman->transaksi->bukti_pembayaran)}}" target="_blank" rel="noopener noreferrer">
                            <button class="btn btn-primary mr-2 btn-round btn-detail-unggah" data-id="{{$peminjaman->transaksi->id}}"><i
                                class="fa fa-money-bill fa-1x" aria-hidden="true"></i> Detail Bukti</button>
                        </a>
                        @endif
                        <a href="{{asset($peminjaman->transaksi->ktp)}}" target="_blank" rel="noopener noreferrer">
                            <button class="btn btn-info mr-2 btn-round btn-detail-unggah" data-id="{{$peminjaman->transaksi->id}}"><i
                                class="fa fa-passport fa-1x" aria-hidden="true"></i> Bukti KTP</button>
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <!-- Modal -->
    <div class="modal fade" id="modalDetail" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detail Peminjaman</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                </div>
                <div class="modal-body">
                    <table class="table table-responsive table-detail">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Merek Kendaraan</th>
                                <th>Tanggal Pinjam</th>
                                <th>Tanggal Kembali</th>
                                <th>Supir</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    {{-- modal unggah --}}
    <div class="modal fade" id="modalUnggah" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Unggah Bukti Pembayaran</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                </div>
                <div class="modal-body">
                    <form id="formUnggah">
                        <input type="hidden" name="id" id="id">
                        <div class="form-group">
                            <label for="buktiPembayaran">Bukti Pembayaran</label>
                            <input type="file" class="form-control" name="bukti_pembayaran" id="buktiPembayaran" required>
                            <div class="invalid-feedback error-bukti-pembayaran"></div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary btn-proses-unggah">Unggah</button>
                </div>
            </div>
        </div>
    </div>
    {{-- akhir --}}
</div>
@endsection

@section('script')
{{-- <script src="{{asset('assets/functions/admin/peminjaman/main.js')}}"></script> --}}
<script>
    $(document).ready(function () {
        $('#tablePeminjaman').DataTable({
            "pagingType": "full_numbers",
            "lengthMenu": [
                [10, 25, 50, -1],
                [10, 25, 50, "All"]
            ],
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search records",
            }   
        });

        $('body').on('click', '.btn-detail', function(){
            let id = $(this).data('id');
            $('.table-detail tbody').empty();
            $('#modalDetail').modal('show');
            $.ajax({
                type: "get",
                url: "/pelanggan/detail-peminjaman/" + id,
                dataType: "json",
                success: function (result) {
                    $.each(result, function (index, value) { 
                        let tr = '<tr>' +
                                    '<td>' + value['no'] + '</td>' +
                                    '<td>' + value['merek'] + '</td>' +
                                    '<td>' + value['tgl_pinjam'] + '</td>' +
                                    '<td>' + value['tgl_kembali'] + '</td>' +
                                    '<td>' + value['supir'] + '</td>' +
                                '</tr>';
                        $('.table-detail tbody').append(tr);
                    });
                },
                error: function (error) {
                    console.log("Error", error);
                },
            });
        });

        $('.btn-unggah').on('click', function(){
            let id = $(this).data('id');
            $('#id').val(id);
            $('#modalUnggah').modal('show');
        });

        $('.btn-proses-unggah').on('click', function(){
            let form = $('#formUnggah')[0]
            let data = new FormData(form)
            data.append('_token', '{{csrf_token()}}')
            $.ajax({
                type: "POST",
                url: "/pelanggan/unggah-bukti",
                data: data,
                processData: false,
                contentType: false,
                cache: false,
                success: function (response) {
                    Swal.fire({
                        title: response.title,
                        text: response.message,
                        icon: response.status,
                        confirmButtonText: 'Ok'
                    });
                    if(response.status == 'success'){
                        $('#modalUnggah').modal('hide');
                        setTimeout(() => {
                            location.reload();
                        }, 1500);
                    }
                },
                error: function (error) {
                    if (error.status == 422) {
                        if (error.responseJSON.errors) {
                            if (error.responseJSON.errors.bukti_pembayaran) {
                                $('#buktiPembayaran').addClass('is-invalid')
                                $('#buktiPembayaran').trigger('focus')
                                $('.error-bukti-pembayaran').html(error.responseJSON.errors.bukti_pembayaran)
                            } else {
                                $('#buktiPembayaran').removeClass('is-invalid')
                                $('.error-bukti-pembayaran').html('')
                            }
                        }
                    }
                },
            });
        });
    });
</script>
@endsection