<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Lokasi_model extends CI_Model
{

    private $table = 'LOKASI';

    public function get_all()
    {
        $sql = "SELECT * FROM {$this->table} ORDER BY NAMA_LOKASI ASC";
        $query = $this->db->query($sql);
        return $query->result();
    }

    public function get_by_id($id)
    {
        $sql = "SELECT * FROM {$this->table} WHERE LOKASI_ID = ?";
        $query = $this->db->query($sql, array($id));
        return $query->row();
    }

    public function insert($data)
    {
        $sql = "INSERT INTO {$this->table} (LOKASI_ID, NAMA_LOKASI, LANTAI, KETERANGAN)
                VALUES (LOKASI_SEQ.NEXTVAL, ?, ?, ?)";

        return $this->db->query($sql, array(
            $data['nama_lokasi'],
            $data['lantai'],
            $data['keterangan']
        ));
    }

    public function update($id, $data)
    {
        $sql = "UPDATE {$this->table} 
                SET NAMA_LOKASI = ?, LANTAI = ?, KETERANGAN = ?
                WHERE LOKASI_ID = ?";

        return $this->db->query($sql, array(
            $data['nama_lokasi'],
            $data['lantai'],
            $data['keterangan'],
            $id
        ));
    }

    public function delete($id)
    {
        $sql = "DELETE FROM {$this->table} WHERE LOKASI_ID = ?";
        return $this->db->query($sql, array($id));
    }
}
