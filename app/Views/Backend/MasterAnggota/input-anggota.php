<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="row">
        <ol class="breadcrumb">
            <li><a href="<?= base_url('admin/dashboard') ?>"><span class="glyphicon glyphicon-home"></span></a></li>
            <li class="active">Input Data Anggota</li>
        </ol>
    </div>

    <div class="panel panel-default">
        <div class="panel-body">
            <h3>Input Anggota</h3>
            <hr />
            <form action="<?= base_url('admin/simpan-anggota');?>" method="post">
                <div class="form-group col-md-6">
                    <label>ID Anggota</label>
                    <!-- Input otomatis terisi dan readonly agar tidak diubah manual -->
                    <input type="text" class="form-control" name="id_anggota" value="<?= $new_id; ?>" readonly>
                    <small class="text-danger">*ID terisi otomatis oleh sistem</small>
                </div>
                <div class="form-group col-md-6">
                    <label>Nama Lengkap</label>
                    <input type="text" class="form-control" name="nama_anggota" required>
                </div>
                
                <div style="clear:both;"></div>

                <div class="form-group col-md-6">
                    <label>Jenis Kelamin</label>
                    <select class="form-control" name="jenis_kelamin" required>
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                </div>
                <div class="form-group col-md-6">
                    <label>No. Telepon</label>
                    <input type="number" class="form-control" name="no_tlp" required>
                </div>
                <div class="form-group col-md-6">
                    <label>Email</label>
                    <input type="email" class="form-control" name="email" required>
                </div>
                <div class="form-group col-md-6">
                    <label>Alamat</label>
                    <textarea class="form-control" name="alamat" rows="3"></textarea>
                </div>
                <div class="form-group col-md-12">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="<?= base_url('admin/master-data-anggota');?>" class="btn btn-default">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>