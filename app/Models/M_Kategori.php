<?php

namespace App\Models;

use CodeIgniter\Model;

class M_Kategori extends Model
{
    protected $table      = 'tbl_kategori';
    protected $primaryKey = 'id_kategori';
    protected $useAutoIncrement = false; 

    protected $allowedFields = ['id_kategori', 'nama_kategori', 'is_delete_ketegori'];

    public function autoNumber()
    {
        $query = $this->db->query("SELECT MAX(id_kategori) as last_id FROM tbl_kategori");
        $row = $query->getRow();
        if ($row && $row->last_id) {
            $old_id = (int) substr($row->last_id, 3);
            $new_id = $old_id + 1;
        } else {
            $new_id = 1;
        }
        return "KAT" . sprintf("%03s", $new_id); 
    }

    public function getDataKategori()
    {
        return $this->where('is_delete_ketegori', '0')->findAll();
    }
}