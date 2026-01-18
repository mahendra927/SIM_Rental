<div class="d-flex card-body justify-content-end">
    <button type="button" class="btn btn-primary btn-add">
        <span class="ti-plus"></span> Tambah Data
    </button>
</div>
<div class="dropdown-divider"></div>
<div class="card-body ">
    <table class="table table-hover table-striped" id="tableKendaraan">
        <thead class="text-center">
            <th>No</th>
            <th>Kategori</th>
            <th>No. Polisi</th>
            <th>Jenis</th>
            <th>Merek</th>
            <th>Bahan Bakar</th>
            <th>Kapasitas</th>
            <th>Harga Sewa</th>
            <th>Foto <br><span class="text-small text-muted">(klik gambar untuk ubah)</span></th>
            {{-- <th>Deskripsi</th> --}}
            <th>Aksi</th>
        </thead>
        <tbody>
            @foreach ($kendaraan as $kendaraan)
            <tr>
                <td>{{$loop->iteration}}</td>
                <td>{{$kendaraan->kategori->nama}}</td>
                <td>{{$kendaraan->no_polisi}}</td>
                <td>{{$kendaraan->jenis}}</td>
                <td>{{$kendaraan->merek}}</td>
                <td>{{$kendaraan->bahan_bakar}}</td>
                <td>{{$kendaraan->kapasitas}}</td>
                <td>{{convertToRupiah($kendaraan->harga_sewa)}}</td>
                <td>
                    <div id="carouselExampleIndicators{{$kendaraan->id}}" class="carousel slide" data-ride="carousel" data-interval="false">
                        <ol class="carousel-indicators">
                            @foreach (json_decode($kendaraan->foto) as $key => $value)
                                <li data-target="#carouselExampleIndicators" data-slide-to="{{$key}}" class="{{$key == 0 ? 'active' : ''}}"></li>
                            @endforeach
                        </ol>
                        <div class="carousel-inner">
                            @foreach (json_decode($kendaraan->foto) as $index => $foto)
                                <div class="carousel-item {{$index == 0 ? 'active' : ''}}">
                                    <img class="d-block w-100 image-update" src="{{asset($foto->foto)}}" width="175" height="175" data-id="{{$foto->id}}" data-kendaraan="{{$kendaraan->id}}" data-foto="{{$foto->foto}}" style="cursor: pointer">
                                </div>
                            @endforeach
                        </div>
                        <a class="carousel-control-prev" href="#carouselExampleIndicators{{$kendaraan->id}}" role="button" data-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="sr-only">Previous</span>
                        </a>
                        <a class="carousel-control-next" href="#carouselExampleIndicators{{$kendaraan->id}}" role="button" data-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="sr-only">Next</span>
                        </a>
                    </div>
                </td>
                {{-- <td>{!! $kendaraan->deskripsi !!}</td> --}}
                <td>
                    <button class="btn btn-success mr-2 btn-round btn-edit" data-id="{{$kendaraan->id}}"><i
                            class="fa fa-pencil-alt fa-1x" aria-hidden="true"></i></button>
                    <button class="btn btn-danger mr-2 btn-round btn-delete" data-id="{{$kendaraan->id}}"><i
                        class="fa fa-trash fa-1x" aria-hidden="true"></i></button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Modal -->
<div class="modal fade" id="modalUpdateImage" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Ubah Gambar</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
            </div>
            <form id="formUpdateImage">
                <div class="modal-body">
                    <div class="container-fluid">
                        <div class="form-group">
                            <input type="text" name="kendaraan_id" id="kendaraanId" hidden>
                            <input type="text" name="foto_id" id="fotoId" hidden>
                            <label for="foto">Foto</label>
                            <input type="file" name="foto" id="foto" class="form-control form-input-bg">
                            <div class="invalid-feedback error-foto"></div>
                        </div>
                        <div class="row">
                            <div class="col-6">
                                <label for="sebelumnya">Foto Sebelumnya</label>
                                <img src="" class="previous-image" width="175">
                            </div>
                            <div class="col-6">
                                <label for="setelah">Foto Setelah</label>
                                <img src="" class="after-image" width="175">
                            </div>
                        </div>
                    </div>
                </div>
            </form>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary btn-update-image">Save</button>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function () {
    $('#tableKendaraan').DataTable({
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