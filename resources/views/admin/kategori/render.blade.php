<div class="d-flex card-body justify-content-end">
    <button type="button" class="btn btn-primary btn-add">
        <span class="ti-plus"></span> Tambah Data
    </button>
</div>
<div class="dropdown-divider"></div>
<div class="card-body ">
    <table class="table table-hover table-striped" id="tableKategori">
        <thead>
            <th>No</th>
            <th>Nama</th>
            <th>Aksi</th>
        </thead>
        <tbody>
            @foreach ($kategori as $kategori)
            <tr>
                <td>{{$loop->iteration}}</td>
                <td>{{$kategori->nama}}</td>
                <td>
                    <button class="btn btn-success mr-2 btn-round btn-edit" data-id="{{$kategori->id}}"><i
                            class="fa fa-pencil-alt fa-1x" aria-hidden="true"></i></button>
                    <button class="btn btn-danger mr-2 btn-round btn-delete" data-id="{{$kategori->id}}"><i
                            class="fa fa-trash fa-1x" aria-hidden="true"></i></button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
<script>
    $(document).ready(function () {
    $('#tableKategori').DataTable({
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