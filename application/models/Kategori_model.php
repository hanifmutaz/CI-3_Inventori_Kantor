<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Kategori_model extends CI_Model
{

    private $table = 'KATEGORI';

    public function get_all()
    {
        $sql = "SELECT * FROM {$this->table} ORDER BY NAMA_KATEGORI ASC";
        $query = $this->db->query($sql);
        return $query->result();
    }

    public function get_by_id($id)
    {
        $sql = "SELECT * FROM {$this->table} WHERE KATEGORI_ID = ?";
        $query = $this->db->query($sql, array($id));
        return $query->row();
    }

    public function insert($data)
    {
        $sql = "INSERT INTO {$this->table} (KATEGORI_ID, NAMA_KATEGORI, KETERANGAN)
                VALUES (KATEGORI_SEQ.NEXTVAL, ?, ?)";

        return $this->db->query($sql, array(
            $data['nama_kategori'],
            $data['keterangan']
        ));
    }

    public function update($id, $data)
    {
        $sql = "UPDATE {$this->table} 
                SET NAMA_KATEGORI = ?, KETERANGAN = ?
                WHERE KATEGORI_ID = ?";

        return $this->db->query($sql, array(
            $data['nama_kategori'],
            $data['keterangan'],
            $id
        ));
    }

    public function delete($id)
    {
        $sql = "DELETE FROM {$this->table} WHERE KATEGORI_ID = ?";
        return $this->db->query($sql, array($id));
    }
}
