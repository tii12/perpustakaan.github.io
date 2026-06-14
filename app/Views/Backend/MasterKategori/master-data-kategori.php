<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="row">
        <ol class="breadcrumb">
            <li><a href="<?= base_url('admin/dashboard') ?>"><span class="glyphicon glyphicon-home"></span></a></li>
            <li class="active">Master Kategori</li>
        </ol>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <h1 class="page-header">Master Data Kategori</h1>
        </div>
    </div>

    <div class="panel panel-default">
        <div class="panel-body">
            <div class="row">
                <div class="col-md-12">
                    <a href="<?= base_url('admin/input-kategori');?>" class="btn btn-primary pull-right" style="margin-bottom: 10px;">Tambah Kategori</a>
                </div>
            </div>
            
            <hr />
            
            <!-- Atribut data-show-refresh dan data-show-columns untuk memunculkan ikon di kanan atas tabel -->
            <table data-toggle="table" 
                   data-pagination="true" 
                   data-search="true" 
                   data-show-refresh="true" 
                   data-show-toggle="true" 
                   data-show-columns="true">
                <thead>
                    <tr>
                        <th data-sortable="true">#</th>
                        <th data-sortable="true">ID Kategori</th>
                        <th data-sortable="true">Nama Kategori</th>
                        <th>Opsi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no=1; foreach($data_kategori as $row): ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $row['id_kategori']; ?></td>
                        <td><?= $row['nama_kategori']; ?></td>
                        <td>
                            <!-- Tombol Edit (Warna Hijau / btn-success) -->
                            <a href="<?= base_url('admin/edit-kategori/'.$row['id_kategori']);?>" class="btn btn-sm btn-success">
                                Edit
                            </a>
                            
                            <!-- Tombol Hapus (Warna Merah / btn-danger) -->
                            <button onclick="confirmDelete('<?= $row['id_kategori']; ?>', '<?= $row['nama_kategori']; ?>')" class="btn btn-sm btn-danger">
                                Hapus
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function confirmDelete(id, nama) {
    if(confirm('Yakin ingin menghapus kategori "' + nama + '" (' + id + ')?')) {
        window.location.href = "<?= base_url('admin/hapus-kategori'); ?>/" + id;
    }
}
</script>