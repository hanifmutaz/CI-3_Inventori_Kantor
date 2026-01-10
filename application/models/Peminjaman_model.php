<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Peminjaman_model extends CI_Model
{

    private $table = 'PEMINJAMAN';
    private $detail_table = 'DETAIL_PEMINJAMAN';

    public function get_all_with_relations()
    {
        $sql = "SELECT 
                    p.PEMINJAMAN_ID,
                    p.USER_ID,
                    u.NAMA AS NAMA_PEMINJAM,
                    u.EMAIL,
                    TO_CHAR(p.TANGGAL_PINJAM, 'DD-MM-YYYY') AS TANGGAL_PINJAM,
                    TO_CHAR(p.TANGGAL_KEMBALI, 'DD-MM-YYYY') AS TANGGAL_KEMBALI,
                    p.STATUS_PEMINJAMAN
                FROM {$this->table} p
                INNER JOIN USERS u ON p.USER_ID = u.USER_ID
                ORDER BY p.PEMINJAMAN_ID DESC";

        $query = $this->db->query($sql);
        return $query->result();
    }

    public function get_by_user($user_id)
    {
        $sql = "SELECT 
                    p.PEMINJAMAN_ID,
                    TO_CHAR(p.TANGGAL_PINJAM, 'DD-MM-YYYY') AS TANGGAL_PINJAM,
                    TO_CHAR(p.TANGGAL_KEMBALI, 'DD-MM-YYYY') AS TANGGAL_KEMBALI,
                    p.STATUS_PEMINJAMAN
                FROM {$this->table} p
                WHERE p.USER_ID = ?
                ORDER BY p.PEMINJAMAN_ID DESC";

        $query = $this->db->query($sql, array($user_id));
        return $query->result();
    }

    public function get_by_id_with_user($id)
    {
        $sql = "SELECT 
                    p.*,
                    u.NAMA AS NAMA_PEMINJAM,
                    u.EMAIL,
                    TO_CHAR(p.TANGGAL_PINJAM, 'DD-MM-YYYY') AS TGL_PINJAM,
                    TO_CHAR(p.TANGGAL_KEMBALI, 'DD-MM-YYYY') AS TGL_KEMBALI
                FROM {$this->table} p
                INNER JOIN USERS u ON p.USER_ID = u.USER_ID
                WHERE p.PEMINJAMAN_ID = ?";

        $query = $this->db->query($sql, array($id));
        return $query->row();
    }

    public function get_detail_with_barang($peminjaman_id)
    {
        $sql = "SELECT 
                    dp.*,
                    b.KODE_BARANG,
                    b.NAMA_BARANG,
                    k.NAMA_KATEGORI,
                    l.NAMA_LOKASI
                FROM {$this->detail_table} dp
                INNER JOIN BARANG b ON dp.BARANG_ID = b.BARANG_ID
                INNER JOIN KATEGORI k ON b.KATEGORI_ID = k.KATEGORI_ID
                INNER JOIN LOKASI l ON b.LOKASI_ID = l.LOKASI_ID
                WHERE dp.PEMINJAMAN_ID = ?";

        $query = $this->db->query($sql, array($peminjaman_id));
        return $query->result();
    }

    public function insert($data)
    {
        // Step 1: Ambil next ID dari sequence
        $sql_seq = "SELECT PEMINJAMAN_SEQ.NEXTVAL AS NEXT_ID FROM DUAL";
        $query_seq = $this->db->query($sql_seq);
        $row = $query_seq->row();
        $next_id = $row->NEXT_ID;

        // Step 2: Insert dengan ID yang sudah dapat
        $sql = "INSERT INTO {$this->table} 
                (PEMINJAMAN_ID, USER_ID, TANGGAL_PINJAM, TANGGAL_KEMBALI, STATUS_PEMINJAMAN)
                VALUES (?, ?, TO_DATE(?, 'YYYY-MM-DD'), TO_DATE(?, 'YYYY-MM-DD'), ?)";

        $result = $this->db->query($sql, array(
            $next_id,
            $data['user_id'],
            $data['tanggal_pinjam'],
            $data['tanggal_kembali'],
            $data['status_peminjaman']
        ));

        return $result ? $next_id : false;
    }

    public function insert_detail($data)
    {
        $sql = "INSERT INTO {$this->detail_table} 
                (DETAIL_PEMINJAMAN_ID, PEMINJAMAN_ID, BARANG_ID, JUMLAH_PINJAM)
                VALUES (DETAIL_PEMINJAMAN_SEQ.NEXTVAL, ?, ?, ?)";

        return $this->db->query($sql, array(
            $data['peminjaman_id'],
            $data['barang_id'],
            $data['jumlah_pinjam']
        ));
    }

    public function update_status($id, $status)
    {
        $sql = "UPDATE {$this->table} SET STATUS_PEMINJAMAN = ? WHERE PEMINJAMAN_ID = ?";
        return $this->db->query($sql, array($status, $id));
    }
}
