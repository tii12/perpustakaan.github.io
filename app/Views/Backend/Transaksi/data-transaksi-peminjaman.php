<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    
    <div class="row" style="margin-top: 15px;">
        <div class="col-lg-12">
            <ol class="breadcrumb">
                <li><a href="<?= base_url('admin/dashboard'); ?>"><span class="glyphicon glyphicon-home"></span></a></li>
                <li>Transaksi</li>
                <li class="active">Data Peminjaman</li>
            </ol>
        </div>
    </div>

    <div class="panel panel-default">
        <div class="panel-body">
            <h2 style="margin-top: 5px; margin-bottom: 20px;">Transaksi Peminjaman Buku</h2>
            
            <div class="row" style="margin-bottom: 15px;">
                <div class="col-md-4 col-md-offset-8">
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="Search">
                        <span class="input-group-btn">
                            <button class="btn btn-default" type="button"><span class="glyphicon glyphicon-refresh"></span></button>
                        </span>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover">
                    <thead>
                        <tr class="active">
                            <th>No Peminjaman</th>
                            <th>Nama Anggota</th>
                            <th>Tanggal Peminjaman</th>
                            <th>Total Buku Yang Dipinjam</th>
                            <th>Status Transaksi</th>
                            <th>Status Ambil Buku</th>
                            <th width="12%">Opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($dataPeminjaman) && is_array($dataPeminjaman)) : ?>
                            <?php foreach ($dataPeminjaman as $row) : ?>
                                <tr>
                                    <td><?= $row['id_peminjaman'] ?? $row['no_peminjaman']; ?></td>
                                    <td><?= $row['nama_anggota']; ?></td>
                                    <td><?= $row['tgl_pinjam']; ?></td>
                                    <td class="text-center"><?= $row['total_buku'] ?? '1'; ?></td>
                                    <td>
                                        <?php if ($row['status_transaksi'] == 'Berjalan') : ?>
                                            <span class="label label-warning" style="font-style: italic; font-size: 90%;">Berjalan</span>
                                        <?php else : ?>
                                            <span class="label label-success" style="font-size: 90%;">Selesai</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= $row['status_ambil'] ?? 'Sudah Diambil'; ?></td>
                                    <td>
                                        <a href="<?= base_url('admin/detail_pinjam/' . sha1($row['no_peminjaman'] ?? $row['id_peminjaman'])); ?>" class="btn btn-primary btn-sm btn-block">
                                            <span class="glyphicon glyphicon-search"></span> Lihat Detail
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <tr>
                                <td colspan="7" class="text-center">Belum ada data transaksi peminjaman.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="row">
                <div class="col-sm-6">
                    <?php 
                        $totalRows = (is_array($dataPeminjaman) || $dataPeminjaman instanceof Countable) ? count($dataPeminjaman) : 0; 
                    ?>
                    <p class="text-muted" style="margin-top: 7px;">Showing 1 to <?= $totalRows; ?> of <?= $totalRows; ?> rows</p>
                </div>
                <div class="col-sm-6 text-right">
                    <ul class="pagination style" style="margin: 0;">
                        <li class="disabled"><a href="#">&lt;&lt;</a></li>
                        <li class="disabled"><a href="#">&lt;</a></li>
                        <li class="active"><a href="#">1</a></li>
                        <li class="disabled"><a href="#">&gt;</a></li>
                        <li class="disabled"><a href="#">&gt;&gt;</a></li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
</div>