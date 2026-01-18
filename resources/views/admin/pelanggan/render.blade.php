{{-- <div class="d-flex card-body justify-content-end">
    <button type="button" class="btn btn-primary btn-add">
        <span class="ti-plus"></span> Tambah Data
    </button>
</div>
<div class="dropdown-divider"></div> --}}
<div class="card-body ">
    <table class="table table-hover table-striped" id="tablePelanggan">
        <thead class="text-center">
            <th>No</th>
            <th>Nama</th>
            <th>Tempat Lahir</th>
            <th>Tanggal Lahir</th>
            <th>Jenis Kelamin</th>
            <th>Telp</th>
            <th>Alamat</th>
            <th>Foto</th>
            <th>Aksi</th>
        </thead>
        <tbody>
            @foreach ($pelanggan as $pelanggan)
            <tr>
                <td>{{$loop->iteration}}</td>
                <td>{{$pelanggan->nama}}</td>
                <td>{{$pelanggan->tempat_lahir}}</td>
                <td>{{convertDate($pelanggan->tanggal_lahir)}}</td>
                <td>{{$pelanggan->jenis_kelamin == true ? 'Laki - Laki' : 'Perempuan'}}</td>
                <td>{{$pelanggan->telp}}</td>
                <td>{{$pelanggan->alamat}}</td>
                <td>
                    <img src="{{asset($pelanggan->foto)}}" width="100px" height="100px">
                </td>
                <td>
                    <button class="btn btn-success mr-2 btn-round btn-edit" data-id="{{$pelanggan->id}}"><i
                            class="fa fa-pencil-alt fa-1x" aria-hidden="true"></i></button>
                            <button class="btn btn-danger mr-2 btn-round btn-delete" data-id="{{$pelanggan->id}}"><i
                                class="fa fa-trash fa-1x" aria-hidden="true"></i></button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<script>
    $(document).ready(function () {
    $('#tablePelanggan').DataTable({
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