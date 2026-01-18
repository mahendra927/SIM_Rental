<table class="table table-hover table-striped" id="tableKategori">
    <thead>
        <th>No</th>
        <th>Nama Penyewa</th>
        <th>Merek Mobil</th>
        <th>Tanggal Sewa</th>
        <th>Supir</th>
        <th>Subtotal</th>
    </thead>
    <tbody>
        @foreach ($data as $data)
        <tr>
            <td>{{$loop->iteration}}</td>
            <td>{{$data->peminjaman->user->nama}}</td>
            <td>{{$data->kendaraan->merek}}</td>
            <td>{{convertDate($data->tgl_pinjam)}}</td>
            <td>{{$data->id_supir != null ? $data->supir->nama : '-'}}</td>
            <td>{{convertToRupiah($data->peminjaman->subtotal)}}</td>
        </tr>
        @endforeach
    </tbody>
</table>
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