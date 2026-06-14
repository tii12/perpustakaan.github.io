<?php

namespace App\Controllers;
// load models
use App\Models\M_Admin;
use App\Models\M_Anggota;
use App\Models\M_Buku;
use App\Models\M_Kategori;
use App\Models\M_Rak;
use App\Models\M_Peminjaman;

use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
class Admin extends BaseController
{
    public function login()
    {
        return view('Backend/Login/login');
    }
    public function dashboard()
    {
        if(session()->get('ses_id')=="" or session()->get('ses_user')=="" or session()->get('ses_level')==""){
            session()->setFlashdata('error','silakan login terlebih dahulu!');
            ?>
            <script>
                document.location = "<?= base_url('admin/login-admin') ?>";
            </script>
            <?php
        }
        else{
            echo view('Backend/Template/header');
            echo view('Backend/Template/sidebar');
            echo view('Backend/Login/dashboard_admin');
            echo view('Backend/Template/footer');
        }
    }
    
    public function autentikasi(){
    $modelAdmin = new M_Admin(); 
    $username = $this->request->getPost('username');
    $password = $this->request->getPost('password');

    // Ambil data user
    $cekUser = $modelAdmin->getDataAdmin(['username_admin' => $username, 'is_delete_admin' => '0']);
    
    if ($cekUser->getNumRows() > 0){
        $dataUser = $cekUser->getRowArray();
        
        // Membandingkan input password dengan Hash ($2y$10...) di database
        if (password_verify($password, $dataUser['password_admin'])) {
            
            // Set Session
            $dataSession = [
                'ses_id'    => $dataUser['id_admin'],
                'ses_user'  => $dataUser['nama_admin'],
                'ses_level' => $dataUser['akses_level']
            ];
            session()->set($dataSession);
            
            session()->setFlashdata('success','Login Berhasil!');
            // SESUAIKAN dengan Routes.php: /admin/dashboard-admin
            return redirect()->to(base_url('admin/dashboard-admin')); 
            
        } else {
            session()->setFlashdata('error', 'Password Salah!');
            return redirect()->back();
        }
    } else {
        session()->setFlashdata('error', 'Username Tidak Ditemukan!');
        return redirect()->back();
    }
}
    public function logout(){
        session()->remove('ses_id');
        session()->remove('ses_user');
        session()->remove('ses_level');
        session()->setFlashdata('info','Anda telah keluar dari sistem!');
        ?>
        <script>
            document.location = "<?= base_url('/admin/login-admin');?>";
        </script>
        <?php
        
    }
    // 1. Fungsi untuk menampilkan halaman form input
    public function input_data_admin()
    {
        if (session()->get('ses_id') == "" || session()->get('ses_user') == "" || session()->get('ses_level') == "") {
            session()->setFlashdata('error', 'Silakan login terlebih dahulu!');
            return redirect()->to(base_url('admin/login-admin'));
        } else {
            echo view('Backend/Template/header');
            echo view('Backend/Template/sidebar');
            echo view('Backend/MasterAdmin/input-admin');
            echo view('Backend/Template/footer');
        }
    }

    // 2. Fungsi untuk memproses penyimpanan data ke database
    public function simpan_data_admin()
    {
        if (session()->get('ses_id') == "" || session()->get('ses_user') == "" || session()->get('ses_level') == "") {
            session()->setFlashdata('error', 'Silakan login terlebih dahulu!');
            return redirect()->to(base_url('admin/login-admin'));
        }

        $modelAdmin = new M_Admin();

        // Ambil data dari form
        $nama     = $this->request->getPost('nama');
        $username = $this->request->getPost('username');
        $level    = $this->request->getPost('level');
        $pass     = $this->request->getPost('password'); // Ambil password dari input

        // Cek duplikasi username
        $cekUname = $modelAdmin->getDataAdmin(['username_admin' => $username])->getNumRows();
        if ($cekUname > 0) {
            session()->setFlashdata('error', 'Username sudah digunakan!!');
            return redirect()->back();
        }

        // Generate ID Otomatis
        $hasil = $modelAdmin->autoNumber()->getRowArray();
        if (!$hasil) {
            $id = "ADM001";
        } else {
            $kode = $hasil['id_admin'];
            $noUrut = (int) substr($kode, -3);
            $noUrut++;
            $id = "ADM" . sprintf("%03s", $noUrut);
        }

        $dataSimpan = [
            'id_admin'       => $id,
            'nama_admin'     => $nama,
            'username_admin' => $username,
            'password_admin' => password_hash($pass, PASSWORD_DEFAULT),
            'akses_level'    => $level,
            'is_delete_admin'=> '0',
            'created_at'     => date('Y-m-d H:i:s'),
            'updated_at'     => date('Y-m-d H:i:s')
        ];

        $modelAdmin->saveDataAdmin($dataSimpan);
        session()->setFlashdata('success', 'Data Admin Berhasil Ditambahkan!!');
        return redirect()->to(base_url('admin/master-data-admin'));
    }
    public function master_data_admin(){
    if(session()->get('ses_id')=="" or session()->get('ses_user')=="" or session()->get('ses_level')==""){
        session()->setFlashdata('error','Silakan login terlebih dahulu!');
        ?>
        <script>
            document.location = "<?= base_url('admin/login-admin');?>";
        </script>
        <?php
    }
    else{
        $modelAdmin = new M_Admin; // inisiasi

        $uri = service('uri');
        $pages = $uri->getSegment(2);
        $dataUser = $modelAdmin->getDataAdmin(['is_delete_admin' => '0', 'akses_level !=' => '1'])->getResultArray();

        $data['pages'] = $pages;
        $data['data_user'] = $dataUser;

        echo view('Backend/Template/header', $data);
        echo view('Backend/Template/sidebar', $data);
        echo view('Backend/MasterAdmin/master-data-admin', $data);
        echo view('Backend/Template/footer', $data);
    }
}
    public function edit_data_admin()
{
    $uri = service('uri');
    $idEdit = $uri->getSegment(3);
    $modelAdmin = new M_Admin;
    // Mengambil data admin dari table admin di database berdasarkan parameter yang dikirimkan
    $dataAdmin = $modelAdmin->getDataAdmin(['sha1(id_admin)' => $idEdit])->getRowArray();
    session()->set(['idUpdate' => $dataAdmin['id_admin']]);

    $page = $uri->getSegment(2);

    $data['pages'] = $uri->getSegment(2);
    $data['web_title'] = "Edit Data Admin";
    $data['data_admin'] = $dataAdmin; // mengirim array data admin ke view

    echo view('Backend/Template/header', $data);
    echo view('Backend/Template/sidebar', $data);
    echo view('Backend/MasterAdmin/edit-admin', $data);
    echo view('Backend/Template/footer', $data);
}    
    public function update_data_admin()
{
    $modelAdmin = new M_Admin;

    $idUpdate = session()->get('idUpdate');
    $nama = $this->request->getPost('nama');
    $level = $this->request->getPost('level');

    if($nama=="" or $level==""){
        session()->setFlashdata('error', 'Isian tidak boleh kosong!!');
        ?>
        <script>
            history.go(-1);
        </script>
        <?php
    }
    else{
        $dataUpdate = [
            'nama_admin' => $nama,
            'akses_level' => $level,
            'updated_at' => date("Y-m-d H:i:s")
        ];
        $whereUpdate = ['id_admin' => $idUpdate];

        $modelAdmin->updateDataAdmin($dataUpdate, $whereUpdate);
        session()->remove('idUpdate');
        session()->setFlashdata('success', 'Data Admin Berhasil Diperbaharui!');
        ?>
        <script>
            document.location = "<?= base_url('admin/master-data-admin');?>";
        </script>
        <?php
    }   
}
    public function hapus_data_admin()
{
    $modelAdmin = new M_Admin;

    $uri = service('uri');
    $idHapus = $uri->getSegment(3);

    $dataUpdate = [
        'is_delete_admin' => '1',
        'updated_at' => date("Y-m-d H:i:s")
    ];
    $whereUpdate = ['sha1(id_admin)' => $idHapus];
    $modelAdmin->updateDataAdmin($dataUpdate, $whereUpdate);
    session()->setFlashdata('success', 'Data Admin Berhasil Dihapus!');
    ?>
    <script>
        document.location = "<?= base_url('admin/master-data-admin'); ?>";
    </script>
    <?php
}
    public function master_data_anggota() {
    if(session()->get('ses_id')=="" || session()->get('ses_user')==""){
        return redirect()->to(base_url('admin/login-admin'));
    }

    $model = new \App\Models\M_Anggota();

    // Mengambil data dalam bentuk array (otomatis dari Model)
    $data['data_anggota'] = $model->getDataAnggota(); 
    $data['page'] = 'master-data-anggota';

    echo view('Backend/Template/header', $data);
    echo view('Backend/Template/sidebar', $data);
    echo view('Backend/MasterAnggota/master-data-anggota', $data);
    echo view('Backend/Template/footer', $data);
}
   // 1. Menampilkan Form Input
    public function input_data_anggota() {
        if(session()->get('ses_id') == ""){
            return redirect()->to(base_url('admin/login-admin'));
        }

        $model = new \App\Models\M_Anggota();

        $data['new_id'] = $model->autoNumber(); // Mengambil ID otomatis (AGT001)
        $data['page']   = 'input-anggota';

        echo view('Backend/Template/header', $data);
        echo view('Backend/Template/sidebar', $data);
        echo view('Backend/MasterAnggota/input-anggota', $data);
        echo view('Backend/Template/footer', $data);
    }

    // 2. Proses Simpan ke Database
    public function simpan_data_anggota() {
        $model = new \App\Models\M_Anggota();

        $data = [
            'id_anggota'        => $this->request->getPost('id_anggota'),
            'nama_anggota'      => $this->request->getPost('nama_anggota'),
            'jenis_kelamin'     => $this->request->getPost('jenis_kelamin'),
            'no_tlp'            => $this->request->getPost('no_tlp'),
            'email'             => $this->request->getPost('email'),
            'alamat'            => $this->request->getPost('alamat'),
            'password_anggota'  => password_hash('12345', PASSWORD_DEFAULT), // Password default
            'is_delete_anggota' => 'N'
        ];

        $model->insert($data);
        session()->setFlashdata('success', 'Data anggota berhasil ditambahkan.');
        return redirect()->to(base_url('admin/master-data-anggota'));
    }

    // Menampilkan Form Edit
public function edit_data_anggota($id) {
    $model = new \App\Models\M_Anggota();
    $data['data_anggota'] = $model->find($id);
    $data['page'] = 'master-data-anggota';

    echo view('Backend/Template/header', $data);
    echo view('Backend/Template/sidebar', $data);
    echo view('Backend/MasterAnggota/edit-anggota', $data); // Pastikan filenya ada
    echo view('Backend/Template/footer', $data);
}

// Proses Hapus
public function hapus_data_anggota($id) {
    $model = new \App\Models\M_Anggota();
    
    $model->update($id, ['is_delete_anggota' => 'Y']); 
    
    session()->setFlashdata('success', 'Data berhasil dihapus');
    return redirect()->to(base_url('admin/master-data-anggota'));
}

    // 4. Proses Update ke Database
    public function update_data_anggota() {
        $model = new \App\Models\M_Anggota();
        $id    = $this->request->getPost('id_anggota');

        $data = [
            'nama_anggota'  => $this->request->getPost('nama_anggota'),
            'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
            'no_tlp'        => $this->request->getPost('no_tlp'),
            'email'         => $this->request->getPost('email'),
            'alamat'        => $this->request->getPost('alamat'),
        ];

        $model->update($id, $data);
        session()->setFlashdata('success', 'Data anggota berhasil diperbarui.');
        return redirect()->to(base_url('admin/master-data-anggota'));
    }

    
    // Tampilan Tabel Utama
    public function master_data_kategori() {
        if(session()->get('ses_id') == ""){
            return redirect()->to(base_url('admin/login-admin'));
        }

        $model = new \App\Models\M_Kategori();
        $data['data_kategori'] = $model->getDataKategori();
        $data['page'] = 'master-data-kategori';

        echo view('Backend/Template/header', $data);
        echo view('Backend/Template/sidebar', $data);
        echo view('Backend/MasterKategori/master-data-kategori', $data);
        echo view('Backend/Template/footer', $data);
    }

    // Form Input Kategori
    public function input_data_kategori() {
        if(session()->get('ses_id') == ""){
            return redirect()->to(base_url('admin/login-admin'));
        }

        $model = new \App\Models\M_Kategori();
        $data['new_id'] = $model->autoNumber(); // Generate KAT001
        $data['page'] = 'master-data-kategori';

        echo view('Backend/Template/header', $data);
        echo view('Backend/Template/sidebar', $data);
        echo view('Backend/MasterKategori/input-kategori', $data);
        echo view('Backend/Template/footer', $data);
    }

    // Simpan Data
    public function simpan_data_kategori() {
        $model = new \App\Models\M_Kategori();
        $model->insert([
            'id_kategori'        => $this->request->getPost('id_kategori'),
            'nama_kategori'      => $this->request->getPost('nama_kategori'),
            'is_delete_ketegori' => '0'
        ]);

        session()->setFlashdata('success', 'Kategori berhasil ditambahkan.');
        return redirect()->to(base_url('admin/master-data-kategori'));
    }

    // Form Edit Kategori
    public function edit_data_kategori($id) {
        if(session()->get('ses_id') == ""){
            return redirect()->to(base_url('admin/login-admin'));
        }

        $model = new \App\Models\M_Kategori();
        $data['data_kategori'] = $model->find($id);
        $data['page'] = 'master-data-kategori';

        echo view('Backend/Template/header', $data);
        echo view('Backend/Template/sidebar', $data);
        echo view('Backend/MasterKategori/edit-kategori', $data);
        echo view('Backend/Template/footer', $data);
    }

    // Update Data
    public function update_data_kategori() {
        $model = new \App\Models\M_Kategori();
        $id = $this->request->getPost('id_kategori');

        $model->update($id, [
            'nama_kategori' => $this->request->getPost('nama_kategori')
        ]);

        session()->setFlashdata('success', 'Kategori berhasil diperbarui.');
        return redirect()->to(base_url('admin/master-data-kategori'));
    }

    // Hapus Data 
    public function hapus_data_kategori($id) {
        $model = new \App\Models\M_Kategori();
        
        // Ubah status is_delete_ketegori menjadi '1'
        $model->update($id, ['is_delete_ketegori' => '1']);

        session()->setFlashdata('success', 'Kategori berhasil dihapus.');
        return redirect()->to(base_url('admin/master-data-kategori'));
    }

 public function master_data_rak()
    {
        if(session()->get('ses_id') == ""){
            session()->setFlashdata('error','Silakan login terlebih dahulu!');
            return redirect()->to(base_url('admin/login-admin'));
        }

        $modelRak = new M_Rak;
        $uri = service('uri');
        $data['pages'] = $uri->getSegment(2);
        $data['data_rak'] = $modelRak->getDataRak(['is_delete_rak' => '0'])->getResultArray();

        echo view('Backend/Template/header', $data);
        echo view('Backend/Template/sidebar', $data);
        echo view('Backend/MasterRak/master-data-rak', $data);
        echo view('Backend/Template/footer', $data);
    }

    public function input_data_rak()
    {
        $uri = service('uri');
        $data['pages'] = $uri->getSegment(2);
        
        echo view('Backend/Template/header', $data);
        echo view('Backend/Template/sidebar', $data);
        echo view('Backend/MasterRak/input-rak', $data);
        echo view('Backend/Template/footer', $data);
    }

    public function simpan_data_rak()
    {
        $modelRak = new M_Rak;
        $nama = $this->request->getPost('nama_rak');

        // Logic Auto Number RAK001
        $getAuto = $modelRak->autoNumber()->getRowArray();
        if(!$getAuto){
            $idRak = "RAK001";
        } else {
            $nomor = substr($getAuto['id_rak'], 3);
            $next = (int)$nomor + 1;
            $idRak = "RAK" . sprintf('%03s', $next);
        }

        $dataInsert = [
            'id_rak' => $idRak,
            'nama_rak' => $nama,
            'is_delete_rak' => '0',
            'created_at' => date("Y-m-d H:i:s")
        ];

        $modelRak->saveDataRak($dataInsert);
        session()->setFlashdata('success', 'Data Rak Berhasil Disimpan!');
        return redirect()->to(base_url('admin/master-data-rak'));
    }

    public function edit_data_rak($idEdit)
    {
        $modelRak = new M_Rak;
        $dataRak = $modelRak->getDataRak(['sha1(id_rak)' => $idEdit])->getRowArray();
        
        session()->set(['idUpdateRak' => $dataRak['id_rak']]);
        
        $data['pages'] = "master-data-rak";
        $data['web_title'] = "Edit Data Rak";
        $data['rak'] = $dataRak;

        echo view('Backend/Template/header', $data);
        echo view('Backend/Template/sidebar', $data);
        echo view('Backend/MasterRak/edit-rak', $data);
        echo view('Backend/Template/footer', $data);
    }

    public function update_data_rak()
    {
        $modelRak = new M_Rak;
        $idUpdate = session()->get('idUpdateRak');
        $nama = $this->request->getPost('nama_rak');

        $dataUpdate = [
            'nama_rak' => $nama,
            'updated_at' => date("Y-m-d H:i:s")
        ];

        $modelRak->updateDataRak($dataUpdate, ['id_rak' => $idUpdate]);
        session()->remove('idUpdateRak');
        session()->setFlashdata('success', 'Data Rak Berhasil Diperbaharui!');
        return redirect()->to(base_url('admin/master-data-rak'));
    }

    public function hapus_data_rak($idHapus)
    {
        $modelRak = new M_Rak;
        $dataUpdate = [
            'is_delete_rak' => '1',
            'updated_at' => date("Y-m-d H:i:s")
        ];
        $modelRak->updateDataRak($dataUpdate, ['sha1(id_rak)' => $idHapus]);
        session()->setFlashdata('success', 'Data Rak Berhasil Dihapus!');
        return redirect()->to(base_url('admin/master-data-rak'));
    }
    public function master_data_buku()
{
    $modelBuku = new M_Buku;
    // Mengambil data keseluruhan buku dari table buku di database
    $dataBuku = $modelBuku->getDataBukuJoin(['tbl_buku.is_delete_buku' => '0'])->getResultArray();

    $uri = service('uri');
    $page = $uri->getSegment(2);

    $data['page'] = $page;
    $data['web_title'] = "Master Data Buku";
    $data['dataBuku'] = $dataBuku; // mengirim array data buku ke view

    echo view('Backend/Template/header', $data);
    echo view('Backend/Template/sidebar', $data);
    echo view('Backend/MasterBuku/master-data-buku', $data);
    echo view('Backend/Template/footer', $data);
}
   public function input_buku()
{
    $modelKategori = new M_Kategori();
    $modelRak = new M_Rak();

    $uri = service('uri');
    $page = $uri->getSegment(2);

    $data['page'] = $page;
    $data['web_title'] = "Input Data Buku";

    // kategori sudah array
    $data['data_kategori'] = $modelKategori->getDataKategori();

    // rak diubah menjadi array
    $data['data_rak'] = $modelRak
        ->getDataRak(['is_delete_rak' => '0'])
        ->getResultArray();

    echo view('Backend/Template/header', $data);
    echo view('Backend/Template/sidebar', $data);
    echo view('Backend/MasterBuku/input-buku', $data);
    echo view('Backend/Template/footer', $data);
}
    public function simpan_buku()
{
    $modelBuku = new M_Buku();

    $judulBuku = $this->request->getPost('judul_buku');
    $pengarang = $this->request->getPost('pengarang');
    $penerbit = $this->request->getPost('penerbit');
    $tahun = $this->request->getPost('tahun');
    $jumlahEksemplar = $this->request->getPost('jumlah_eksemplar');
    $kategoriBuku = $this->request->getPost('id_kategori');
    $keterangan = $this->request->getPost('keterangan');
    $rak = $this->request->getPost('id_rak');

    // Validasi File Cover Buku
    if(!$this->validate([
        'cover_buku' => 'uploaded[cover_buku]|max_size[cover_buku, 1024]|ext_in[cover_buku,jpg,jpeg,png]',
    ])){
        session()->setFlashdata('error', "Format file yang diizinkan : jpg, jpeg, png dengan maksimal ukuran 1 MB");
        return redirect()->to('/admin/input-buku')->withInput();
    }

    // Validasi File E-Book
    if(!$this->validate([
        'e_book' => 'uploaded[e_book]|max_size[e_book, 10240]|ext_in[e_book,pdf]',
    ])){
        session()->setFlashdata('error', "Format file yang diizinkan : pdf dengan maksimal ukuran 10 MB");
        return redirect()->to('/admin/input-buku')->withInput();
    }

    $coverBuku = $this->request->getFile('cover_buku');
    $ext1 = $coverBuku->getClientExtension();
    $namaFile1 = "Cover-Buku-" . date("ymdHis") . "." . $ext1;
    // Pindahkan ke folder public/Assets/CoverBuku
    $coverBuku->move('Assets/CoverBuku', $namaFile1);

    // Ambil file e-book
    $eBook = $this->request->getFile('e_book');
    $ext2 = $eBook->getClientExtension();
    $namaFile2 = "E-Book-" . date("ymdHis") . "." . $ext2;
    // Pindahkan ke folder public/Assets/E-Book
    $eBook->move('Assets/E-Book', $namaFile2);

    // --- PROSES AUTO NUMBER (ID BUKU) ---
    
    $hasil = $modelBuku->autoNumber()->getRowArray();
    if (!$hasil) {
        $id = "BKU001";
    } else {
        $kode = $hasil['id_buku'];
        $noUrut = (int) substr($kode, -3);
        $noUrut++;
        $id = "BKU" . sprintf("%03s", $noUrut);
    }
    $dataSimpan = [
    'id_buku'         => $id,
    'judul_buku'      => ucwords($judulBuku),
    'pengarang'       => ucwords($pengarang),
    'penerbit'        => ucwords($penerbit),
    'tahun'           => $tahun,
    'jumlah_eksemplar'=> $jumlahEksemplar,
    'id_kategori'     => $kategoriBuku,
    'keterangan'      => $keterangan,
    'id_rak'          => $rak,
    'cover_buku'      => $namaFile1,
    'e_book'          => $namaFile2,
    'is_delete_buku'  => '0',
    'created_at'      => date('Y-m-d H:i:s'),
    'updated_at'      => date('Y-m-d H:i:s')
];

$modelBuku->saveDataBuku($dataSimpan);
session()->setFlashdata('success', 'Data Buku Berhasil Diperbaharui!');
?>
<script>
    document.location = "<?= base_url('admin/master-data-buku'); ?>";
</script>
<?php
    }
    public function hapus_buku()
{
    $modelBuku = new M_Buku;

    $uri = service('uri');
    $idHapus = $uri->getSegment(3);

    $dataHapus = $modelBuku->getDataBuku(['id_buku' => $idHapus])->getRowArray();
    
    // Tentukan path lengkap ke file
    $pathCover = 'Assets/CoverBuku/' . $dataHapus['cover_buku'];
    $pathEbook = 'Assets/E-Book/' . $dataHapus['e_book'];

    // 1. Cek & Hapus File Cover
    // file_exists() memastikan program tidak error jika file fisik tidak ditemukan
    if (!empty($dataHapus['cover_buku']) && file_exists($pathCover)) {
        unlink($pathCover);
    }

    // 2. Cek & Hapus File E-Book
    if (!empty($dataHapus['e_book']) && file_exists($pathEbook)) {
        unlink($pathEbook);
    }

    // 3. Lanjutkan hapus data di database
    $modelBuku->hapusDataBuku(['id_buku' => $idHapus]);
    
    session()->setFlashdata('success', 'Data Buku Berhasil Dihapus!');
    ?>
    <script>
        document.location = "<?= base_url('admin/master-data-buku'); ?>";
    </script>
    <?php
}
    public function edit_buku($id)
{
    $modelBuku = new M_Buku;
    $modelKategori = new M_Kategori;
    $modelRak = new M_Rak;

    $uri = service('uri');
    $idEdit = $uri->getSegment(3); // Menangkap BKU001

    // PERBAIKAN: Hapus sha1() agar cocok dengan ID asli
    $dataBuku = $modelBuku->getDataBukuJoin(['tbl_buku.id_buku' => $idEdit])->getRowArray();
    
    if (!$dataBuku) {
        session()->setFlashdata('error', 'Data tidak ditemukan!');
        return redirect()->to(base_url('admin/master-data-buku'));
    }

    $data['page'] = $uri->getSegment(2);
    $data['web_title'] = "Edit Data Buku";
    $data['buku'] = $dataBuku;
    // Baris 690 dan 691 diubah menjadi:
    $data['dataKategori'] = $modelKategori->getDataKategori(['is_delete_kategori' => '0']);
    $data['dataRak']      = $modelRak->getDataRak(['is_delete_rak' => '0']);
    echo view('Backend/Template/header', $data);
    echo view('Backend/Template/sidebar', $data);
    echo view('Backend/MasterBuku/edit-buku', $data);
    echo view('Backend/Template/footer', $data);
}
    public function update_buku($id)
{
    $modelBuku = new M_Buku();
    $bukuLama = $modelBuku->getDataBuku(['id_buku' => $id])->getRowArray();

    $fileCover = $this->request->getFile('cover_buku');
    $fileEbook = $this->request->getFile('e_book');

    // Logika Ganti Cover
    if ($fileCover->isValid() && !$fileCover->hasMoved()) {
        $namaCover = "Cover-Buku-" . date("ymdHis") . "." . $fileCover->getClientExtension();
        $fileCover->move('Assets/CoverBuku', $namaCover);
        // Hapus file lama jika ada
        $pathCoverLama = 'Assets/CoverBuku/' . $bukuLama['cover_buku'];

        if (!empty($bukuLama['cover_buku']) && is_file($pathCoverLama)) {
        unlink($pathCoverLama);
}
    } else {
        $namaCover = $bukuLama['cover_buku'];
    }

    // Logika Ganti E-book
    if ($fileEbook->isValid() && !$fileEbook->hasMoved()) {
        $namaEbook = "E-Book-" . date("ymdHis") . "." . $fileEbook->getClientExtension();
        $fileEbook->move('Assets/E-Book', $namaEbook);
        // Hapus file lama jika ada
        $pathEbookLama = 'Assets/E-Book/' . $bukuLama['e_book'];

        if (!empty($bukuLama['e_book']) && is_file($pathEbookLama)) {
        unlink($pathEbookLama);
}
    } else {
        $namaEbook = $bukuLama['e_book'];
    }

    $dataUpdate = [
        'judul_buku'      => ucwords($this->request->getPost('judul_buku')),
        'pengarang'       => ucwords($this->request->getPost('pengarang')),
        'penerbit'        => ucwords($this->request->getPost('penerbit')),
        'tahun'           => $this->request->getPost('tahun'),
        'jumlah_eksemplar'=> $this->request->getPost('jumlah_eksemplar'),
        'id_kategori'     => $this->request->getPost('id_kategori'),
        'keterangan'      => $this->request->getPost('keterangan'),
        'id_rak'          => $this->request->getPost('id_rak'),
        'cover_buku'      => $namaCover,
        'e_book'          => $namaEbook,
        'updated_at'      => date('Y-m-d H:i:s')
    ];

    $modelBuku->updateDataBuku($dataUpdate, ['id_buku' => $id]);
    session()->setFlashdata('success', 'Data Buku Berhasil Diperbaharui!');
    return redirect()->to(base_url('admin/master-data-buku'));
}
   public function peminjaman_step1()
{
    $uri = service('uri');
    $page = $uri->getSegment(2);

    $data['page'] = $page;
    $data['web_title'] = "Transaksi Peminjaman";

    echo view('Backend/Template/header', $data);
    echo view('Backend/Template/sidebar', $data);
    echo view('Backend/Transaksi/peminjaman-step-1', $data);
    echo view('Backend/Template/footer', $data);
}

public function peminjaman_step2()
{
    $modelAnggota = new M_Anggota;
    $modelBuku = new M_Buku;
    $modelPeminjaman = new M_Peminjaman;

    $uri = service('uri');
    $page = $uri->getSegment(2);

    if ($this->request->getPost('id_anggota')) {
        $idAnggota = $this->request->getPost('id_anggota');
        session()->set(['idAgt' => $idAnggota]);
    } else {
        $idAnggota = session()->get('idAgt');
    }

    if (!$idAnggota) {
        return redirect()->to(base_url('admin/peminjaman-step-1'));
    }

    $cekPeminjaman = $modelPeminjaman->getDataPeminjaman([
        'id_anggota' => $idAnggota,
        'status_transaksi' => "Berjalan"
    ]);

    if ($cekPeminjaman->getNumRows() > 0) {
        session()->setFlashdata(
            'error',
            'Transaksi Tidak Dapat Dilakukan, Masih Ada Transaksi Peminjaman yang Belum Diselesaikan!!'
        );
        session()->remove('idAgt');
        return redirect()->to(base_url('admin/peminjaman-step-1'));
    } else {
        
        // Mengambil data anggota murni berdasarkan input ID agar tidak tertukar nama
        $db = \Config\Database::connect();
        $dataAnggota = $db->table('tbl_anggota')
            ->where('id_anggota', $idAnggota)
            ->get()
            ->getRowArray();

        if (empty($dataAnggota)) {
            session()->setFlashdata('error', 'ID Anggota tidak ditemukan!');
            session()->remove('idAgt');
            return redirect()->to(base_url('admin/peminjaman-step-1'));
        }

        $dataBuku = $modelBuku
            ->getDataBukuJoin()
            ->getResultArray();

        $jumlahTemp = $modelPeminjaman
            ->getDataTemp([
                'id_anggota' => $idAnggota
            ])->getNumRows();

        $dataTemp = $modelPeminjaman
            ->getDataTempJoin([
                'tbl_temp_peminjaman.id_anggota' => $idAnggota
            ])->getResultArray();

        $data['jumlahTemp'] = $jumlahTemp;
        $data['page'] = $page;
        $data['web_title'] = "Transaksi Peminjaman";
        $data['dataAnggota'] = $dataAnggota;
        $data['dataBuku'] = $dataBuku;
        $data['dataTemp'] = $dataTemp;

        echo view('Backend/Template/header', $data);
        echo view('Backend/Template/sidebar', $data);
        echo view('Backend/Transaksi/peminjaman-step-2', $data);
        echo view('Backend/Template/footer', $data);
    }
}
public function simpan_temp_pinjam()
{
    $modelPeminjaman = new M_Peminjaman;
    $modelBuku = new M_Buku;

    $uri = service('uri');
    $idBuku = $uri->getSegment(3);

    // ambil data buku
    $dataBuku = $modelBuku
        ->getDataBuku([
            'sha1(id_buku)' => $idBuku
        ])->getRowArray();

    // cek buku sudah ada di keranjang atau belum
    $adaTemp = $modelPeminjaman
        ->getDataTemp([
            'id_buku' => $dataBuku['id_buku'],
            'id_anggota' => session()->get('idAgt')
        ])->getNumRows();

    // cek transaksi berjalan
    $adaBerjalan = $modelPeminjaman
        ->getDataPeminjaman([
            'id_anggota' => session()->get('idAgt'),
            'status_transaksi' => "Berjalan"
        ])->getNumRows();

    if ($adaTemp) {

        session()->setFlashdata(
            'error',
            'Satu Anggota Hanya Bisa Meminjam 1 Buku dengan Judul yang Sama!'
        );

        return redirect()->back();

    } elseif ($adaBerjalan) {

        session()->setFlashdata(
            'error',
            'Masih ada transaksi peminjaman yang belum diselesaikan!'
        );

        return redirect()->back();

    } else {

        // simpan ke tabel temp
        $dataSimpanTemp = [
            'id_anggota' => session()->get('idAgt'),
            'id_buku' => $dataBuku['id_buku'],
            'jumlah_temp' => 1
        ];

        $modelPeminjaman->saveDataTemp($dataSimpanTemp);

        // update stok
        $stok = $dataBuku['jumlah_eksemplar'] - 1;

        $dataUpdate = [
            'jumlah_eksemplar' => $stok
        ];

        $modelBuku->updateDataBuku(
            $dataUpdate,
            ['id_buku' => $dataBuku['id_buku']]
        );

        session()->setFlashdata(
            'success',
            'Buku berhasil masuk ke keranjang!'
        );

        return redirect()->to(base_url('admin/peminjaman-step-2'));
    }
}

public function hapus_peminjaman()
{
    $modelPeminjaman = new M_Peminjaman;
    $modelBuku = new M_Buku;

    $uri = service('uri');
    $idBuku = $uri->getSegment(3);

    $dataBuku = $modelBuku
        ->getDataBuku([
            'sha1(id_buku)' => $idBuku
        ])->getRowArray();

    $modelPeminjaman->hapusDataTemp([
        'sha1(id_buku)' => $idBuku,
        'id_anggota' => session()->get('idAgt')
    ]);

    $stok = $dataBuku['jumlah_eksemplar'] + 1;

    $dataUpdate = [
        'jumlah_eksemplar' => $stok
    ];

    $modelBuku->updateDataBuku(
        $dataUpdate,
        ['sha1(id_buku)' => $idBuku]
    );

    ?>
    <script>
        document.location = "<?= base_url('admin/peminjaman-step-2'); ?>";
    </script>
    <?php
}

public function simpan_transaksi_peminjaman()
{
    $modelPeminjaman = new M_Peminjaman;

    $idPeminjaman = date("ymdHis");
    $time_sekarang = time();

    $kembali = date(
        "Y-m-d",
        strtotime("+7 days", $time_sekarang)
    );

    $jumlahPinjam = $modelPeminjaman
        ->getDataTemp([
            'id_anggota' => session()->get('idAgt')
        ])->getNumRows();

   $dataQR = $idPeminjaman;
    // 1. GENERATE QR CODE DENGAN LOGO
    $namaQR = "qr_" . $idPeminjaman . ".png";
    $pathQR = FCPATH . 'Assets/qr_code/' . $namaQR;

    // Pastikan folder ada
    if (!file_exists(FCPATH . 'Assets/qr_code/')) {
        mkdir(FCPATH . 'Assets/qr_code/', 0777, true);
    }
$result = Builder::create()
    ->writer(new PngWriter())
    ->data($dataQR)
    ->encoding(new Encoding('UTF-8'))
    ->errorCorrectionLevel(ErrorCorrectionLevel::High)
    ->size(300)
    ->margin(10)
    ->build();

$namaQR = "qr_" . $idPeminjaman . ".png";

$result->saveToFile(
    FCPATH . 'Assets/qr_code/' . $namaQR
);
    $dataSimpan = [
        'no_peminjaman' => $idPeminjaman,
        'id_anggota' => session()->get('idAgt'),
        'tgl_pinjam' => date("Y-m-d"),
        'total_pinjam' => $jumlahPinjam,
        'id_admin' => '-',
        'qr_code' => $namaQR,
        'status_transaksi' => "Berjalan",
        'status_ambil_buku' => "Sudah Diambil"
    ];

    $modelPeminjaman->saveDataPeminjaman($dataSimpan);

    $dataTemp = $modelPeminjaman
        ->getDataTemp([
            'id_anggota' => session()->get('idAgt')
        ])->getResultArray();

    foreach ($dataTemp as $sementara) {

        $simpanDetail = [
            'no_peminjaman' => $idPeminjaman,
            'id_buku' => $sementara['id_buku'],
            'status_pinjam' => "Sedang Dipinjam",
            'perpanjangan' => "2",
            'tgl_kembali' => $kembali
        ];

        $modelPeminjaman->saveDataDetail($simpanDetail);
    }

    $modelPeminjaman->hapusDataTemp([
        'id_anggota' => session()->get('idAgt')
    ]);

    session()->remove('idAgt');

    session()->setFlashdata(
        'success',
        'Data Peminjaman Buku Berhasil Disimpan!'
    );

    ?>
    <script>
        document.location = "<?= base_url('admin/data-transaksi-peminjaman'); ?>";
    </script>
    <?php
}
   public function detail_pinjam($id_token = null)
{
    if (!$id_token) {
        return redirect()->to(base_url('admin/data-transaksi-peminjaman'));
    }

    // Mengambil data detail menggunakan Query Builder langsung dengan mencocokkan token SHA1
    $db = \Config\Database::connect();
    $queryDetail = $db->table('tbl_detail_peminjaman')
        ->select('
            tbl_detail_peminjaman.*, 
            tbl_buku.judul_buku, 
            tbl_buku.pengarang, 
            tbl_buku.penerbit
        ')
        ->join('tbl_buku', 'tbl_buku.id_buku = tbl_detail_peminjaman.id_buku', 'left')
        // Bagian ini mencocokkan SHA1 dari kolom no_peminjaman di database dengan token acak dari URL
        ->where('SHA1(tbl_detail_peminjaman.no_peminjaman)', $id_token)
        ->get()
        ->getResultArray();

    $data['page']           = "data-transaksi-peminjaman";
    $data['web_title']      = "Detail Transaksi Peminjaman";
    $data['dataPeminjaman'] = !empty($queryDetail) ? $queryDetail : [];

    echo view('Backend/Template/header', $data);
    echo view('Backend/Template/sidebar', $data);
    echo view('Backend/Transaksi/detail-pinjam', $data); 
    echo view('Backend/Template/footer', $data);
}
    public function detail_transaksi($id)
{
    $modelPeminjaman = new M_Peminjaman;

    $dataDetail = $modelPeminjaman
        ->getDetailPeminjaman($id);

    $data['web_title'] = "Detail Transaksi";
    $data['detail'] = $dataDetail;

    echo view('Backend/Template/header', $data);
    echo view('Backend/Template/sidebar', $data);
    echo view('Backend/Transaksi/detail-transaksi', $data);
    echo view('Backend/Template/footer', $data);
}
public function data_transaksi_peminjaman()
{
    $db = \Config\Database::connect();
    
    // Explicit SELECT untuk menjamin nama_anggota dinamis & id_peminjaman terdefinisi
    $dataTransaksi = $db->table('tbl_peminjaman')
        ->select('
            tbl_peminjaman.no_peminjaman, 
            tbl_peminjaman.no_peminjaman AS id_peminjaman, 
            tbl_peminjaman.id_anggota, 
            tbl_peminjaman.tgl_pinjam, 
            tbl_peminjaman.total_pinjam AS total_buku, 
            tbl_peminjaman.status_transaksi, 
            tbl_peminjaman.status_ambil_buku,
            tbl_anggota.nama_anggota
        ')
        ->join('tbl_anggota', 'tbl_anggota.id_anggota = tbl_peminjaman.id_anggota', 'left')
        ->orderBy('tbl_peminjaman.no_peminjaman', 'DESC')
        ->get()
        ->getResultArray();

    $data['page']              = "data-transaksi-peminjaman";
    $data['web_title']         = "Transaksi Peminjaman Buku";
    $data['dataPeminjaman']    = $dataTransaksi;

    echo view('Backend/Template/header', $data);
    echo view('Backend/Template/sidebar', $data);
    echo view('Backend/Transaksi/data-transaksi-peminjaman', $data);
    echo view('Backend/Template/footer', $data);
}

}
