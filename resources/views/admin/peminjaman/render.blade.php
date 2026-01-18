{{-- <div class="d-flex card-body justify-content-end">
    <button type="button" class="btn btn-primary btn-add">
        <span class="ti-plus"></span> Tambah Data
    </button>
</div>
<div class="dropdown-divider"></div> --}}
<div class="card-body ">
    <table class="table table-hover table-striped" id="tablePeminjaman">
        <thead>
            <th>No</th>
            <th>Nama</th>
            <th>Subtotal</th>
            <th>Status Pembayaran</th>
            <th>Status</th>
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
                    @if ($peminjaman->pengembalian->status == 1)
                    <span class="badge badge-success">Sudah Dikembalikan</span>
                    @else
                    <span class="badge badge-warning">Belum Dikembalikan</span>
                    @endif
                    @endif
                </td>
                <td>
                    <button class="btn btn-success mr-2 btn-round btn-detail" data-id="{{$peminjaman->id}}"><i
                            class="fa fa-eye fa-1x" aria-hidden="true"></i></button>
                            @if ($peminjaman->transaksi->status == 0)
                                <button class="btn btn-validasi btn-primary" data-id="{{$peminjaman->id}}" data-status="1"><i class="fa fa-check-circle" aria-hidden="true"></i> Validasi Pembayaran</button>
                            @else
                                <button class="btn btn-validasi btn-danger" data-id="{{$peminjaman->id}}" data-status="0"><i class="fa fa-ban" aria-hidden="true"></i> Batalkan Pembayaran</button>
                            @endif
                            <a href="{{asset($peminjaman->transaksi->bukti_pembayaran)}}" target="_blank" rel="noopener noreferrer">
                                <button class="btn btn-info mr-2 btn-round btn-detail-unggah" data-id="{{$peminjaman->transaksi->id}}"><i
                                    class="fa fa-money-bill fa-1x" aria-hidden="true"></i> Detail Bukti</button>
                            </a>
                            <a href="{{asset($peminjaman->transaksi->ktp)}}" target="_blank" rel="noopener noreferrer">
                                <button class="btn btn-info mr-2 btn-round btn-detail-unggah" data-id="{{$peminjaman->transaksi->id}}"><i
                                    class="fa fa-passport fa-1x" aria-hidden="true"></i> Bukti KTP</button>
                            </a>
                            @if ($peminjaman->status == 1)
                            @if ($peminjaman->pengembalian->status == 0)
                            <button class="btn btn-success mr-2 btn-round btn-kembali" data-id="{{$peminjaman->id}}" data-status="1"><i
                                class="fa fa-undo" aria-hidden="true"></i> Proses Pengembalian</button>
                            @else
                            <button class="btn btn-danger mr-2 btn-round btn-kembali" data-id="{{$peminjaman->id}}" data-status="0"><i
                                class="fa fa-redo" aria-hidden="true"></i> Batalkan Pengembalian</button>
                            @endif
                            @endif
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
});
</script>