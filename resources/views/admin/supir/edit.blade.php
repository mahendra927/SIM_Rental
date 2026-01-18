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
                    <label for="nama">Nama</label>
                    <input type="text" name="supir_id" id="supirId" value="{{$supir->id}}" hidden>
                    <input type="text" class="form-control form-input-bg" id="nama" placeholder="masukkan nama" name="nama" value="{{$supir->nama}}"/>
                    <div class="invalid-feedback error-nama"></div>
                </div>
                <div class="form-group">
                    <label for="noktp">No. KTP</label>
                    <input type="text" class="form-control form-input-bg" id="noktp" placeholder="masukkan no ktp" name="no_ktp" value="{{$supir->no_ktp}}"/>
                    <div class="invalid-feedback error-noktp"></div>
                </div>
                <div class="form-group">
                    <label for="nosim">No. SIM</label>
                    <input type="text" class="form-control form-input-bg" id="nosim" placeholder="masukkan no sim" name="no_sim" value="{{$supir->no_sim}}" />
                    <div class="invalid-feedback error-nosim"></div>
                </div>
                <div class="form-group">
                    <label for="tempatLahir">Tempat Lahir</label>
                    <input type="text" class="form-control form-input-bg" id="tempatLahir" placeholder="masukkan tempat lahir" name="tempat_lahir" value="{{$supir->tempat_lahir}}"/>
                    <div class="invalid-feedback error-tempat-lahir"></div>
                </div>
                <div class="form-group">
                    <label for="tanggalLahir">Tanggal Lahir</label>
                    <input type="date" class="form-control form-input-bg" id="tanggalLahir" placeholder="masukkan tanggal lahir" name="tanggal_lahir" value="{{$supir->tgl_lahir}}"/>
                    <div class="invalid-feedback error-tanggal-lahir"></div>
                </div>
                <div class="form-group">
                    <label for="jenisKelamin">Jenis Kelamin</label>
                    <select name="jenis_kelamin" id="jenisKelamin" class="form-control">
                        <option value="">Pilih jenis kelamin</option>
                        <option value="1" {{$supir->jenis_kelamin == true ? 'selected' : ''}}>Laki - Laki</option>
                        <option value="0" {{$supir->jenis_kelamin == false ? 'selected' : ''}}>Perempuan</option>
                    </select>
                    <div class="invalid-feedback error-jenis-kelamin"></div>
                </div>
            </div>
            <div class="col-6">
                <div class="form-group">
                    <label for="telp">No. Hp</label>
                    <input type="text" class="form-control form-input-bg" id="telp" placeholder="masukkan no. hp" name="telp" value="{{$supir->telp}}"/>
                    <div class="invalid-feedback error-telp"></div>
                </div>
                <div class="form-group">
                    <label for="alamat">Alamat</label>
                    <input type="text" class="form-control form-input-bg" id="alamat" placeholder="masukkan no. hp" name="alamat" value="{{$supir->alamat}}"/>
                    <div class="invalid-feedback error-alamat"></div>
                </div>
                <div class="form-group">
                    <label for="foto">Foto</label>
                    <input type="file" class="form-control form-input-bg" id="foto" placeholder="masukkan foto" name="foto"/>
                    <span class="text-muted text-small">*kosongkan jika tidak ingin mengganti foto</span>
                    <div class="invalid-feedback error-foto"></div>
                </div>
                <div class="form-group">
                    <label for="status">Status</label>
                    <select name="status" id="status" class="form-control">
                        <option value="">Pilih status supir</option>
                        <option value="1" {{$supir->status == true ? 'selected' : ''}}>Aktif</option>
                        <option value="0" {{$supir->status == false ? 'selected' : ''}}>Tidak Aktif</option>
                    </select>
                    <div class="invalid-feedback error-status"></div>
                </div>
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