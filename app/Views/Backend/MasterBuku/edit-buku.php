<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="row">
        <ol class="breadcrumb">
            <li><a href="#"><em class="fa fa-home"></em></a></li>
            <li class="active">Edit Data Buku</li>
        </ol>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <h1 class="page-header">Edit Data Buku</h1>
        </div>
    </div>

    <div class="panel panel-default">
        <div class="panel-heading">Form Edit Buku</div>
        <div class="panel-body">
            <form action="<?= base_url('admin/update-buku/' . $buku['id_buku']); ?>" method="post" enctype="multipart/form-data">
                
                <div class="form-group">
                    <label>Judul Buku</label>
                    <input type="text" name="judul_buku" class="form-control" value="<?= $buku['judul_buku']; ?>" required>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Pengarang</label>
                            <input type="text" name="pengarang" class="form-control" value="<?= $buku['pengarang']; ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Penerbit</label>
                            <input type="text" name="penerbit" class="form-control" value="<?= $buku['penerbit']; ?>" required>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Tahun Terbit</label>
                            <input type="number" name="tahun" class="form-control" value="<?= $buku['tahun']; ?>" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Jumlah Eksemplar</label>
                           <input type="number" name="jumlah_eksemplar" class="form-control" value="<?= $buku['jumlah_eksemplar']; ?>" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Kategori</label>
                            <select name="id_kategori" class="form-control">
                                <?php foreach($dataKategori as $kat): ?>
                                    <option value="<?= $kat['id_kategori']; ?>" <?= ($kat['id_kategori'] == $buku['id_kategori']) ? 'selected' : ''; ?>>
                                        <?= $kat['nama_kategori']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                <div class="form-group">
                    <label>Rak</label>
                    <select name="id_rak" class="form-control" required>
                        <option value="">-- Pilih Rak --</option>
                        <?php foreach($dataRak as $r): ?>
                            <option value="<?= $r['id_rak']; ?>"
                                <?= ($r['id_rak'] == $buku['id_rak']) ? 'selected' : ''; ?>>
                                <?= $r['nama_rak']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
                <div class="form-group">
                    <label>Keterangan</label>
                    <textarea name="keterangan" class="form-control" rows="3"><?= $buku['keterangan']; ?></textarea>
                </div>

                <div class="form-group">
                    <label>Cover Buku Saat Ini</label>
                    <div style="margin-bottom: 10px;">
                        <img src="<?= base_url('Assets/CoverBuku/' . $buku['cover_buku']); ?>" width="150" class="img-thumbnail">
                    </div>
                    <label>Ganti Cover (Kosongkan jika tidak diubah)</label>
                    <input type="file" name="cover_buku" class="form-control">
                </div>

                <div class="form-group">
                    <label>File E-Book Saat Ini</label>
                    <div style="margin-bottom: 10px;">
                        <iframe src="<?= base_url('Assets/E-Book/' . $buku['e_book']); ?>" width="100%" height="300px" style="border:1px solid #ddd;"></iframe>
                    </div>
                    <label>Ganti File E-Book (Format PDF - Kosongkan jika tidak diubah)</label>
                    <input type="file" name="e_book" class="form-control">
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="<?= base_url('admin/master-data-buku'); ?>" class="btn btn-default">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>