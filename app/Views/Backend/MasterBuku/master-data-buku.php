<link rel="stylesheet" href="https://cdn.datatables.net/1.10.24/css/dataTables.bootstrap.min.css">
<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="row">
        <ol class="breadcrumb">
            <li><a href="#"><em class="fa fa-home"></em></a></li>
            <li class="active">Master Data Buku</li>
        </ol>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <h1 class="page-header">Data Buku</h1>
        </div>
    </div>

    <div class="panel panel-default">
        <div class="panel-heading">
            Daftar Buku
            <span class="pull-right">
                <a href="<?= base_url('/admin/input-buku'); ?>" class="btn btn-primary" style="margin-top: -5px;">
                    <i class="fa fa-plus"></i> Tambah Data Buku
                </a>
            </span>
        </div>
        <div class="panel-body">
            <div class="canvas-wrapper">
                <div class="table-responsive">
                   <table class="table table-bordered table-striped" 
                   id="example1"
                    data-toggle="table" 
                    data-pagination="true" 
                    data-search="true" 
                    data-show-refresh="true" 
                    data-show-toggle="true" 
                    data-show-columns="true" 
                    data-page-list="[10, 25, 50, 100, all]">
                    <thead>
                        <tr>
                            <th class="text-center" data-sortable="true">No</th>
                            <th class="text-center">Cover Buku</th>
                            <th data-sortable="true">Judul Buku</th>
                            <th data-sortable="true">Pengarang</th>
                            <th>Penerbit</th>
                            <th class="text-center">Tahun</th>
                            <th class="text-center">Jumlah</th>
                            <th>Kategori</th>
                            <th>Keterangan</th>
                            <th>Rak</th>
                            <th class="text-center">Opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach($dataBuku as $row): ?>
                            <tr>
                                <td class="text-center"><?= $no++; ?></td>
                                <td class="text-center">
                                    <img src="<?= base_url('Assets/CoverBuku/' . $row['cover_buku']); ?>" width="60" class="img-thumbnail">
                                </td>
                                <td><?= $row['judul_buku']; ?></td>
                                <td><?= $row['pengarang']; ?></td>
                                <td><?= $row['penerbit']; ?></td>
                                <td class="text-center"><?= $row['tahun']; ?></td>
                                <td class="text-center"><?= $row['jumlah_eksemplar']; ?></td>
                                <td><?= $row['nama_kategori']; ?></td>
                                <td><?= $row['keterangan']; ?></td>
                                <td><?= $row['nama_rak']; ?></td>
                                <td class="text-center">
                                    <a href="<?= base_url('admin/edit-buku/' . $row['id_buku']); ?>" 
                                    class="btn btn-success btn-sm">
                                    <i class="fa fa-edit"></i> Edit
                                    </a>
                                    <a href="<?= base_url('admin/hapus-buku/' . $row['id_buku']); ?>" 
                                    class="btn btn-danger btn-sm" 
                                    onclick="return confirm('Yakin ingin menghapus buku ini?')">
                                    <i class="fa fa-trash"></i> Hapus
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table> 
                </div>
            </div>
        </div>
    </div>
</div>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.10.24/js/dataTables.bootstrap.min.js"></script>

<script>
    $(document).ready(function() {
        $('#example1').DataTable({
            "paging": true,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": false,
            "language": {
                "search": "Cari:",
                "lengthMenu": "_MENU_ data per halaman",
                "zeroRecords": "Data tidak ditemukan",
                "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                "infoEmpty": "Menampilkan 0 sampai 0 dari 0 data",
                "paginate": {
                    "first": "<<",
                    "last": ">>",
                    "next": ">",
                    "previous": "<"
                }
            }
        });
    } );
</script>