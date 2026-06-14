<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="row">
        <ol class="breadcrumb">
            <li><a href="<?= base_url('admin/dashboard-admin') ?>"><span class="glyphicon glyphicon-home"></span></a></li>
            <li class="active">Edit Data Admin</li>
        </ol>
    </div><div class="row">
        <div class="col-lg-12">
            <h1 class="page-header">Edit Admin</h1>
        </div>
    </div><div class="panel panel-default">
        <div class="panel-body">
            <form action="<?php echo base_url('admin/update-admin');?>" method="post">
                <input type="hidden" name="id_admin" value="<?php echo $data_admin['id_admin'];?>">
                
                <div class="form-group col-md-6">
                    <label>Nama Admin</label>
                    <input type="text" class="form-control" name="nama" value="<?php echo $data_admin['nama_admin'];?>" required>
                </div>
                <div style="clear:both;"></div>

                <div class="form-group col-md-6">
                    <label>Username Admin</label>
                    <input type="text" class="form-control" value="<?php echo $data_admin['username_admin'];?>" readonly name="username">
                </div>
                <div style="clear:both;"></div>

                <div class="form-group col-md-6">
                    <label>Akses Level</label>
                    <select class="form-control" name="level" required>
                        <option value="2" <?= ($data_admin['akses_level']=="2") ? "selected" : ""; ?>>Superadmin</option>
                        <option value="3" <?= ($data_admin['akses_level']=="3") ? "selected" : ""; ?>>Admin</option>
                    </select>
                </div>
                <div style="clear:both;"></div>

                <div class="form-group col-md-6">
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="<?php echo base_url('admin/master-data-admin');?>" class="btn btn-danger">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div> `