<?php

namespace App\Models;

use CodeIgniter\Model;

class M_Anggota extends Model
{
    protected $table      = 'tbl_anggota'; 
    protected $primaryKey = 'id_anggota';
    // id_anggota adalah VARCHAR, maka autoIncrement harus false
    protected $useAutoIncrement = false; 
    
    protected $allowedFields = [
        'id_anggota', 'nama_anggota', 'jenis_kelamin', 
        'no_tlp', 'alamat', 'email', 
        'password_anggota', 'is_delete_anggota'
    ];

    public function getDataAnggota()
    {
    
        return $this->where('is_delete_anggota', 'N')->findAll();
    }

    public function getAnggotaById($id)
    {
        return $this->where('id_anggota', $id)->first();
    }

    public function autoNumber()
{
    $query = $this->db->query("SELECT MAX(id_anggota) as last_id FROM tbl_anggota");
    $row = $query->getRow();
    
    if ($row && $row->last_id) {
        $old_id = (int) substr($row->last_id, 3);
        $new_id = $old_id + 1;
    } else {
        $new_id = 1;
    }
    
    return "AGT" . sprintf("%03s", $new_id);
}
}