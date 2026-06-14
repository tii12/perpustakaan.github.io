<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">

    <!-- Header -->
    <div class="row" style="margin-top:20px;">
        <div class="col-lg-12">
            <h1 class="page-header" style="margin-top:0;">
                <span class="glyphicon glyphicon-list-alt"></span>
                Detail Rincian Peminjaman Buku
            </h1>
        </div>
    </div>

    <!-- Panel -->
    <div class="panel panel-default" style="border-radius:10px; overflow:hidden; border:none; box-shadow:0 2px 10px rgba(0,0,0,0.08);">

        <!-- Heading -->
        <div class="panel-heading" style="padding:15px 20px; background:#f8f9fa;">
            <h4 style="margin:0;">
                <span class="glyphicon glyphicon-book"></span>
                Data Buku Yang Dipinjam
            </h4>
        </div>
  <div class="row">
    <div class="col-md-12">
        <div class="panel panel-default" style="border-radius:10px; padding:15px; text-align:center;">
            <h4>QR Code Peminjaman</h4>
            <hr>
            <?php 
            // Pastikan Anda mengirimkan $no_peminjaman ke view ini dari Controller
            $fileQR = 'Assets/qr_code/qr_' . $dataPeminjaman[0]['no_peminjaman'] . '.png';
            
            if (file_exists(FCPATH . $fileQR)) : ?>
                <img src="<?= base_url($fileQR); ?>" alt="QR Peminjaman" width="200px" style="border: 2px solid #ddd; padding: 5px;">
                <br><br>
                <a href="<?= base_url($fileQR); ?>" download class="btn btn-success">
                    <span class="glyphicon glyphicon-download-alt"></span> Download QR Code
                </a>
            <?php else : ?>
                <p class="text-danger">QR Code tidak ditemukan.</p>
            <?php endif; ?>
        </div>
    </div>
</div>
        <!-- Body -->
        <div class="panel-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover">

                    <thead style="background:#f5f5f5;">
                        <tr>
                            <th width="5%" class="text-center">No</th>
                            <th width="20%">No Peminjaman</th>
                            <th>Judul Buku</th>
                            <th width="20%">Pengarang</th>
                            <th width="15%">Penerbit</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (!empty($dataPeminjaman)) : ?>

                        <?php $no = 1; ?>

                        <?php foreach ($dataPeminjaman as $buku) : ?>

                            <tr>

                                <td class="text-center">
                                    <?= $no++; ?>
                                </td>

                                <td>
                                    <span class="label label-primary" style="font-size:13px; padding:6px 10px;">
                                        <?= $buku['no_peminjaman']; ?>
                                    </span>
                                </td>

                                <td>
                                    <strong><?= $buku['judul_buku']; ?></strong>
                                </td>

                                <td><?= $buku['pengarang']; ?></td>

                                <td><?= $buku['penerbit']; ?></td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else : ?>

                        <tr>
                            <td colspan="5" class="text-center text-danger">
                                Data detail peminjaman tidak ditemukan.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

            <!-- Tombol -->
            <div style="margin-top:25px; text-align:right;">

                <a href="<?= base_url('admin/data-transaksi-peminjaman'); ?>"
                   class="btn btn-default"
                   style="
                        padding:10px 22px;
                        border-radius:30px;
                        font-size:14px;
                        box-shadow:0 2px 5px rgba(0,0,0,0.1);
                   ">

                    <span class="glyphicon glyphicon-arrow-left"></span>
                    Kembali

                </a>

            </div>

        </div>

    </div>

</div>