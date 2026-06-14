<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="row">
        <ol class="breadcrumb">
            <li><a href="#"><span class="glyphicon glyphicon-home"></span></a></li>
            <li class="active">Edit Data Anggota</li>
        </ol>
    </div>

    <div class="panel panel-default">
        <div class="panel-body">
            <h3>Edit Anggota: <?= $data_anggota['id_anggota']; ?></h3>
            <hr />
            <form action="<?= base_url('admin/update-anggota');?>" method="post">
                <input type="hidden" name="id_anggota" value="<?= $data_anggota['id_anggota']; ?>">
                
                <div class="form-group col-md-6">
                    <label>Nama Lengkap</label>
                    <input type="text" class="form-control" name="nama_anggota" value="<?= $data_anggota['nama_anggota']; ?>" required>
                </div>
                <div class="form-group col-md-6">
                    <label>Jenis Kelamin</label>
                    <select class="form-control" name="jenis_kelamin">
                        <option value="L" <?= ($data_anggota['jenis_kelamin']=='L')?'selected':''; ?>>Laki-laki</option>
                        <option value="P" <?= ($data_anggota['jenis_kelamin']=='P')?'selected':''; ?>>Perempuan</option>
                    </select>
                </div>
                <div class="form-group col-md-6">
                    <label>No. Telepon</label>
                    <input type="number" class="form-control" name="no_tlp" value="<?= $data_anggota['no_tlp']; ?>">
                </div>
                <div class="form-group col-md-6">
                    <label>Email</label>
                    <input type="email" class="form-control" name="email" value="<?= $data_anggota['email']; ?>">
                </div>
                <div class="form-group col-md-12">
                    <label>Alamat</label>
                    <textarea class="form-control" name="alamat" rows="3"><?= $data_anggota['alamat']; ?></textarea>
                </div>
                <div class="form-group col-md-12">
                    <button type="submit" class="btn btn-success">Update Data</button>
                    <a href="<?= base_url('admin/master-data-anggota');?>" class="btn btn-danger">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>