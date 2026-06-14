<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">

    <h2>Detail Transaksi Peminjaman</h2>
    <hr>

    <table class="table table-bordered">

        <thead>
            <tr>
                <th>Judul Buku</th>
                <th>Pengarang</th>
                <th>Status Pinjam</th>
                <th>Tanggal Kembali</th>
            </tr>
        </thead>

        <tbody>

            <?php foreach($detail as $data){ ?>

            <tr>

                <td><?= $data['judul_buku']; ?></td>

                <td><?= $data['pengarang']; ?></td>

                <td><?= $data['status_pinjam']; ?></td>

                <td><?= $data['tgl_kembali']; ?></td>

            </tr>

            <?php } ?>

        </tbody>

    </table>

</div>