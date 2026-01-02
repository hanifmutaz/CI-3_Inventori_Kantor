<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Kondisi_model extends CI_Model
{

    private $table = 'KONDISI';

    public function get_all()
    {
        $sql = "SELECT * FROM {$this->table} ORDER BY NAMA_KONDISI ASC";
        $query = $this->db->query($sql);
        return $query->result();
    }

    public function get_by_id($id)
    {
        $sql = "SELECT * FROM {$this->table} WHERE KONDISI_ID = ?";
        $query = $this->db->query($sql, array($id));
        return $query->row();
    }

    public function insert($data)
    {
        $sql = "INSERT INTO {$this->table} (KONDISI_ID, NAMA_KONDISI, KETERANGAN)
                VALUES (KONDISI_SEQ.NEXTVAL, ?, ?)";

        return $this->db->query($sql, array(
            $data['nama_kondisi'],
            $data['keterangan']
        ));
    }

    public function update($id, $data)
    {
        $sql = "UPDATE {$this->table} 
                SET NAMA_KONDISI = ?, KETERANGAN = ?
                WHERE KONDISI_ID = ?";

        return $this->db->query($sql, array(
            $data['nama_kondisi'],
            $data['keterangan'],
            $id
        ));
    }

    public function delete($id)
    {
        $sql = "DELETE FROM {$this->table} WHERE KONDISI_ID = ?";
        return $this->db->query($sql, array($id));
    }
}
