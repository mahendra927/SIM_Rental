<div class="d-flex card-body justify-content-end">
    <button type="button" class="btn btn-primary btn-add">
        <span class="ti-plus"></span> Tambah Data
    </button>
</div>
<div class="dropdown-divider"></div>
<div class="card-body ">
    <table class="table table-hover table-striped" id="tableSupir">
        <thead class="text-center">
            <th>No</th>
            <th>Nama</th>
            <th>No. KTP</th>
            <th>No. SIM</th>
            <th>Tempat Lahir</th>
            <th>Tanggal Lahir</th>
            <th>Jenis Kelamin</th>
            <th>Telp</th>
            <th>Alamat</th>
            <th>Foto</th>
            <th>Aksi</th>
        </thead>
        <tbody>
            @foreach ($supir as $supir)
            <tr>
                <td>{{$loop->iteration}}</td>
                <td>{{$supir->nama}}</td>
                <td>{{$supir->no_ktp}}</td>
                <td>{{$supir->no_sim}}</td>
                <td>{{$supir->tempat_lahir}}</td>
                <td>{{convertDate($supir->tgl_lahir)}}</td>
                <td>{{$supir->jenis_kelamin == true ? 'Laki - Laki' : 'Perempuan'}}</td>
                <td>{{$supir->telp}}</td>
                <td>{{$supir->alamat}}</td>
                <td>
                    <img src="{{asset($supir->foto)}}" width="100px" height="100px">
                </td>
                <td>
                    <button class="btn btn-success mr-2 btn-round btn-edit" data-id="{{$supir->id}}"><i
                            class="fa fa-pencil-alt fa-1x" aria-hidden="true"></i></button>
                    <button class="btn btn-danger mr-2 btn-round btn-delete" data-id="{{$supir->id}}"><i
                        class="fa fa-trash fa-1x" aria-hidden="true"></i></button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<script>
    $(document).ready(function () {
    $('#tableSupir').DataTable({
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