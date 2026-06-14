<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="panel panel-default">
        <div class="panel-body">
            <h3>Input Kategori Baru</h3>
            <hr />
            <form action="<?= base_url('admin/simpan-kategori');?>" method="post">
                <div class="form-group">
                    <label>ID Kategori</label>
                    <input type="text" class="form-control" name="id_kategori" value="<?= $new_id; ?>" readonly>
                </div>
                <div class="form-group">
                    <label>Nama Kategori</label>
                    <input type="text" class="form-control" name="nama_kategori" required>
                </div>
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="<?= base_url('admin/master-data-kategori');?>" class="btn btn-default">Batal</a>
            </form>
        </div>
    </div>
</div>