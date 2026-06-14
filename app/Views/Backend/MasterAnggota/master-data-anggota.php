<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="row">
        <ol class="breadcrumb">
            <li><a href="<?= base_url('admin/dashboard') ?>"><span class="glyphicon glyphicon-home"></span></a></li>
            <li class="active">Master Anggota</li>
        </ol>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <h1 class="page-header">Master Data Anggota</h1>
        </div>
    </div>

    <div class="panel panel-default">
        <div class="panel-body">
            <div class="row">
                <div class="col-md-12">
                    <a href="<?= base_url('admin/input-anggota');?>" class="btn btn-primary pull-right">Tambah Anggota</a>
                </div>
            </div>
            <hr />
            
            <table data-toggle="table" 
                   data-pagination="true" 
                   data-search="true"
                   data-show-refresh="true"
                   data-show-toggle="true"
                   data-show-columns="true">
                <thead>
                    <tr>
                        <th data-sortable="true">#</th>
                        <th data-sortable="true">ID</th>
                        <th data-sortable="true">Nama Anggota</th>
                        <th>L/P</th>
                        <th>No. Telp</th>
                        <th>Email</th>
                        <th>Opsi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no=1; foreach($data_anggota as $row): ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $row['id_anggota']; ?></td>
                        <td><?= $row['nama_anggota']; ?></td>
                        <td><?= $row['jenis_kelamin']; ?></td>
                        <td><?= $row['no_tlp']; ?></td>
                        <td><?= $row['email']; ?></td>
                        <td>
                            <!-- Tombol Edit (Warna Hijau/Success) -->
                            <a href="<?= base_url('admin/edit-anggota/'.$row['id_anggota']);?>" class="btn btn-sm btn-success">
                                Edit
                            </a>
                            
                            <!-- Tombol Hapus (Warna Merah/Danger) -->
                            <button onclick="confirmDelete('<?= $row['id_anggota']; ?>', '<?= $row['nama_anggota']; ?>')" class="btn btn-sm btn-danger">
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
    if(confirm('Yakin ingin menghapus anggota "' + nama + '"?')) {
        window.location.href = "<?= base_url('admin/hapus-anggota'); ?>/" + id;
    }
}
</script>