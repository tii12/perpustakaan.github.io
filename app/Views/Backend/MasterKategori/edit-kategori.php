<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="row">
        <ol class="breadcrumb">
            <li><a href="<?= base_url('admin/dashboard') ?>"><span class="glyphicon glyphicon-home"></span></a></li>
            <li><a href="<?= base_url('admin/master-data-kategori') ?>">Master Kategori</a></li>
            <li class="active">Edit Kategori</li>
        </ol>
    </div><!--/.row-->

    <div class="row">
        <div class="col-lg-12">
            <h1 class="page-header">Edit Kategori</h1>
        </div>
    </div><!--/.row-->

    <div class="row">
        <div class="col-md-6">
            <div class="panel panel-default">
                <div class="panel-heading">Form Perubahan Data</div>
                <div class="panel-body">
                    <form action="<?= base_url('admin/update-kategori');?>" method="post">
                        <?= csrf_field(); ?>
                        
                        <div class="form-group">
                            <label>ID Kategori</label>
                            <!-- ID menggunakan readonly karena primary key VARCHAR tidak boleh diubah untuk menjaga relasi data -->
                            <input type="text" class="form-control" name="id_kategori" value="<?= $data_kategori['id_kategori']; ?>" readonly>
                            <p class="help-block">ID Kategori tidak dapat diubah.</p>
                        </div>

                        <div class="form-group">
                            <label>Nama Kategori</label>
                            <input type="text" class="form-control" name="nama_kategori" value="<?= $data_kategori['nama_kategori']; ?>" placeholder="Masukkan nama kategori baru" required>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">Update Data</button>
                            <a href="<?= base_url('admin/master-data-kategori');?>" class="btn btn-default">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div><!--/.row-->
</div><!--/.main-->