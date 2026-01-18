<div class="d-flex card-body justify-content-end">
    <button type="button" class="btn btn-info btn-kategori">
        <span class="ti-eye"></span> Data Kategori
    </button>
</div>
<div class="dropdown-divider"></div>
<div class="card-body">
    <form class="form-horizontal mt-4 pt-4" id="formUpdate">
        <div class="form-group">
            <label for="nama">Nama</label>
            <input type="text" name="kategori_id" hidden value="{{$kategori->id}}">
            <input type="text" class="form-control form-input-bg" id="nama" placeholder="kategori" name="nama"
                value="{{$kategori->nama}}" />
            <div class="invalid-feedback error-nama"></div>
        </div>
    </form>
</div>
<div class="card-footer">
    <div class="d-flex justify-content-end">
        <button type="button" class="btn btn-info btn-lg px-4 btn-update">
            Simpan
        </button>
    </div>
</div>