<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Barang_model extends CI_Model
{

    private $table = 'BARANG';

    public function get_all_with_relations()
    {
        $sql = "SELECT 
                    b.BARANG_ID,
                    b.KODE_BARANG,
                    b.NAMA_BARANG,
                    b.JUMLAH,
                    TO_CHAR(b.TANGGAL_PEROLEHAN, 'DD-MM-YYYY') AS TANGGAL_PEROLEHAN,
                    b.STATUS_BARANG,
                    k.NAMA_KATEGORI,
                    l.NAMA_LOKASI,
                    l.LANTAI,
                    ko.NAMA_KONDISI
                FROM {$this->table} b
                INNER JOIN KATEGORI k ON b.KATEGORI_ID = k.KATEGORI_ID
                INNER JOIN LOKASI l ON b.LOKASI_ID = l.LOKASI_ID
                INNER JOIN KONDISI ko ON b.KONDISI_ID = ko.KONDISI_ID
                ORDER BY b.KODE_BARANG ASC";

        $query = $this->db->query($sql);
        return $query->result();
    }

    public function get_by_id($id)
    {
        $sql = "SELECT * FROM {$this->table} WHERE BARANG_ID = ?";
        $query = $this->db->query($sql, array($id));
        return $query->row();
    }

    public function get_available_barang()
    {
        $sql = "SELECT * FROM {$this->table} 
                WHERE STATUS_BARANG = 'Tersedia' AND JUMLAH > 0
                ORDER BY NAMA_BARANG ASC";
        $query = $this->db->query($sql);
        return $query->result();
    }

    public function insert($data)
    {
        $sql = "INSERT INTO {$this->table} 
                (BARANG_ID, KODE_BARANG, NAMA_BARANG, KATEGORI_ID, LOKASI_ID, KONDISI_ID, JUMLAH, TANGGAL_PEROLEHAN, STATUS_BARANG)
    VALUES (BARANG_SEQ.NEXTVAL, ?, ?, ?, ?, ?, ?, TO_DATE(?, 'YYYY-MM-DD'), ?)";
        return $this->db->query($sql, array(
            $data['kode_barang'],
            $data['nama_barang'],
            $data['kategori_id'],
            $data['lokasi_id'],
            $data['kondisi_id'],
            $data['jumlah'],
            $data['tanggal_perolehan'],
            $data['status_barang']
        ));
    }

    public function update($id, $data)
    {
        $sql = "UPDATE {$this->table} 
                SET NAMA_BARANG = ?, KATEGORI_ID = ?, LOKASI_ID = ?, KONDISI_ID = ?, 
                    JUMLAH = ?, TANGGAL_PEROLEHAN = TO_DATE(?, 'YYYY-MM-DD'), STATUS_BARANG = ?
                WHERE BARANG_ID = ?";

        return $this->db->query($sql, array(
            $data['nama_barang'],
            $data['kategori_id'],
            $data['lokasi_id'],
            $data['kondisi_id'],
            $data['jumlah'],
            $data['tanggal_perolehan'],
            $data['status_barang'],
            $id
        ));
    }

    public function update_stock($barang_id, $jumlah_perubahan, $operation = 'subtract')
    {
        if ($operation == 'subtract') {
            $sql = "UPDATE {$this->table} SET JUMLAH = JUMLAH - ? WHERE BARANG_ID = ?";
        } else {
            $sql = "UPDATE {$this->table} SET JUMLAH = JUMLAH + ? WHERE BARANG_ID = ?";
        }

        return $this->db->query($sql, array($jumlah_perubahan, $barang_id));
    }

    public function delete($id)
    {
        $sql = "DELETE FROM {$this->table} WHERE BARANG_ID = ?";
        return $this->db->query($sql, array($id));
    }
}
