<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="row">
        <ol class="breadcrumb">
            <li><a href="#"><span class="glyphicon glyphicon-home"></span></a></li>
            <li>Master Data Buku</li>
            <li class="active">Input Data Buku</li>
        </ol>
    </div><div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">Input Buku</div>
                <div class="panel-body">
                    <div class="col-md-12">
                        <form role="form" action="<?= base_url('admin/simpan-buku'); ?>" method="post" enctype="multipart/form-data">
                            <?= csrf_field(); ?>

                            <div class="form-group">
                                <label>Judul Buku</label>
                                <input type="text" name="judul_buku" class="form-control" placeholder="Masukkan Judul Buku" required>
                            </div>

                            <div class="form-group">
                                <label>Pengarang</label>
                                <input type="text" name="pengarang" class="form-control" placeholder="Masukkan Nama Pengarang" required>
                            </div>

                            <div class="form-group">
                                <label>Penerbit</label>
                                <input type="text" name="penerbit" class="form-control" placeholder="Masukkan Nama Penerbit" required>
                            </div>

                            <div class="form-group">
                                <label>Tahun</label>
                                <input type="number" name="tahun" class="form-control" placeholder="Masukkan Tahun" required>
                            </div>

                            <div class="form-group">
                                <label>Jumlah Eksemplar</label>
                                <input type="number" name="jumlah_eksemplar" class="form-control" placeholder="Masukkan Jumlah Eksemplar" required>
                            </div>

                           <div class="form-group">
                            <label>Kategori Buku</label>
                            <select name="id_kategori" class="form-control" required>
                                <option value="">-- Pilih Kategori Buku --</option>
                                <?php foreach($data_kategori as $k): ?>
                                    <option value="<?= $k['id_kategori']; ?>">
                                        <?= $k['nama_kategori']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                            <div class="form-group">
                                <label>Keterangan</label>
                                <textarea name="keterangan" class="form-control" rows="3" placeholder="Masukkan Keterangan"></textarea>
                            </div>

                            <div class="form-group">
                            <label>Rak</label>
                            <select name="id_rak" class="form-control" required>
                                <option value="">-- Pilih Rak --</option>
                                <?php foreach($data_rak as $r): ?>
                                    <option value="<?= $r['id_rak']; ?>">
                                        <?= $r['nama_rak']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                            <div class="form-group">
    <label>Cover Buku</label>

    <div style="margin-bottom:10px;">
        <img id="preview-cover"
             src="https://via.placeholder.com/250x300?text=Preview+Cover"
             width="250"
             class="img-thumbnail">
    </div>

    <input type="file"
           name="cover_buku"
           accept="image/*"
           onchange="previewCover(event)">

    <p class="help-block">
        Format file yang diizinkan : jpg, jpeg, png Maksimal ukuran 1 MB
    </p>
</div>

<div class="form-group">
    <label>E-Book</label>

    <div style="margin-bottom:10px;">
        <iframe id="preview-pdf"
                width="100%"
                height="400px"
                style="border:1px solid #ddd;">
        </iframe>
    </div>

    <input type="file"
           name="e_book"
           accept="application/pdf"
           onchange="previewPDF(event)">

    <p class="help-block">
        Format file yang diizinkan : pdf Maksimal ukuran 10 MB
    </p>
</div>

<script>
function previewCover(event){
    const image = document.getElementById('preview-cover');
    image.src = URL.createObjectURL(event.target.files[0]);
}

function previewPDF(event){
    const pdf = document.getElementById('preview-pdf');
    pdf.src = URL.createObjectURL(event.target.files[0]);
}
</script>
                            <button type="submit" class="btn btn-primary">Simpan</button>
                            <a href="<?= base_url('admin/master-data-buku'); ?>" class="btn btn-danger">Batal</a>
                        </form>
                    </div>
                </div>
            </div>
        </div></div></div>```