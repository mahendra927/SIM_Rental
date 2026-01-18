<div class="d-flex card-body justify-content-end">
    <button type="button" class="btn btn-info btn-kendaraan">
        <span class="ti-eye"></span> Data Kendaraan
    </button>
</div>
<div class="dropdown-divider"></div>
<div class="card-body">
    <form class="form-horizontal mt-4 pt-4" id="formUpdate" enctype="multipart/form-data">
        <div class="row">
            <div class="col-6">
                <div class="form-group">
                    <input type="text" name="kendaraan_id" id="kendaraanId" value="{{$kendaraan->id}}" hidden>
                    <label for="kategori">Kategori Kendaraan</label>
                    <select name="kategori" id="kategori" class="form-control">
                        @foreach ($kategori as $key => $value)
                            <option value="{{$key}}" {{$kendaraan->kategori_id == $key ? 'selected' : ''}}>{{$value}}</option>
                        @endforeach
                    </select>
                    <div class="invalid-feedback error-kategori"></div>
                </div>
                <div class="form-group">
                    <label for="nopol">No. Polisi</label>
                    <input type="text" class="form-control form-input-bg" id="nopol" placeholder="masukkan no polisi kendaraan" name="nopol" value="{{$kendaraan->no_polisi}}"/>
                    <div class="invalid-feedback error-nopol"></div>
                </div>
                <div class="form-group">
                    <label for="jenis">Jenis Kendaraan</label>
                    <select name="jenis" id="jenis" class="form-control">
                        <option value="manual" {{$kendaraan->jenis == 'manual' ? 'selected' : ''}}>Manual</option>
                        <option value="otomatis" {{$kendaraan->jenis == 'otomatis' ? 'selected' : ''}}>Otomatis</option>
                    </select>
                    <div class="invalid-feedback error-jenis"></div>
                </div>
                <div class="form-group">
                    <label for="merek">Merek Kendaraan</label>
                    <input type="text" class="form-control form-input-bg" id="merek" placeholder="masukkan merek kendaraan" name="merek" value="{{$kendaraan->merek}}"/>
                    <div class="invalid-feedback error-merek"></div>
                </div>
                <div class="form-group">
                    <label for="bahanBakar">Bahan Bakar Kendaraan</label>
                    <input type="text" class="form-control form-input-bg" id="bahanBakar" placeholder="masukkan bahan bakar kendaraan" name="bahan_bakar" value="{{$kendaraan->bahan_bakar}}"/>
                    <div class="invalid-feedback error-bahan-bakar"></div>
                </div>
                <div class="form-group">
                    <label for="kapasitas">Kapasitas Kendaraan</label>
                    <input type="text" class="form-control form-input-bg" id="kapasitas" placeholder="masukkan kapasitas kendaraan" name="kapasitas" value="{{$kendaraan->kapasitas}}"/>
                    <div class="invalid-feedback error-kapasitas"></div>
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="hargaSewa">Harga Sewa Kendaraan</label>
                    <input type="text" class="form-control form-input-bg" id="hargaSewa" placeholder="masukkan harga sewa kendaraan" name="harga_sewa" value="{{$kendaraan->harga_sewa}}"/>
                    <div class="invalid-feedback error-harga-sewa"></div>
                </div>
                {{-- <div class="form-group">
                    <label for="foto">Foto Kendaraan</label>
                    <input type="file" class="form-control form-input-bg" id="foto" placeholder="masukkan foto kendaraan" name="foto[]" multiple="multiple"/>
                    <div class="invalid-feedback error-foto"></div>
                </div> --}}
                <div class="form-group">
                    <label for="deskripsi">Deskripsi Kendaraan</label>
                    <textarea name="deskripsi" id="deskripsi" class="form-control form-input-bg" rows="8">{!! $kendaraan->deskripsi !!}</textarea>
                    <div class="invalid-feedback error-deskripsi"></div>
                </div>
                {{-- <hr>
                <div class="form-group">
                    <label for="Foto">Tambah Foto</label>
                    <input type="file" class="form-control form-input-bg" id="foto" placeholder="masukkan foto kendaraan" name="foto[]" multiple="multiple"/>
                    <span class="text-small text-muted">*kosongkan jika tidak ingin menambahkan foto</span>
                    <div class="invalid-feedback error-foto"></div>
                </div> --}}
            </div>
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

<script>
    $(document).ready(function () {
        $('#deskripsi').summernote({
            height: 300,
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'italic', 'underline', 'clear']],
                ['fontname', ['fontname']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['height', ['height']],
                ['table', ['table']],
                ['insert', ['link', 'picture', 'hr']],
                ['view', ['fullscreen', 'codeview', 'help']],
            ],
            popatmouseup: true,
        });
    });
</script>