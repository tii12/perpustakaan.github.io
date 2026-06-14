<?php
namespace App\Models;

use CodeIgniter\Model;

class M_Buku extends Model
{
    protected $table = 'tbl_buku';

    public function getDataBuku($where = false)
    {
        $builder = $this->db->table($this->table);
        $builder->select('*');
        $builder->orderBy('judul_buku', 'ASC');

        if ($where !== false) {
            $builder->where($where);
        }

        return $builder->get(); 
    }
    
    public function getDataBukuJoin($where = false)
    {
        $builder = $this->db->table($this->table);
        $builder->select('tbl_buku.*, tbl_kategori.nama_kategori, tbl_rak.nama_rak');
        $builder->join('tbl_kategori', 'tbl_kategori.id_kategori = tbl_buku.id_kategori', 'LEFT');
        $builder->join('tbl_rak', 'tbl_rak.id_rak = tbl_buku.id_rak', 'LEFT');
        $builder->orderBy('tbl_buku.judul_buku', 'ASC');

        if ($where !== false) {
            $builder->where($where);
        }

        return $builder->get(); 
    }

    public function saveDataBuku($data)
    {
        return $this->db->table($this->table)->insert($data);
    }

    public function updateDataBuku($data, $where)
    {
        return $this->db->table($this->table)
                        ->where($where)
                        ->update($data);
    }

    public function autoNumber()
    {
        return $this->db->table($this->table)
                        ->select('id_buku')
                        ->orderBy('id_buku', 'DESC')
                        ->limit(1)
                        ->get(); 
    }

    public function hapusDataBuku($where)
    {
        return $this->db->table($this->table)->delete($where);
    }
}