<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pengembalian_model extends CI_Model
{

    private $table = 'PENGEMBALIAN';
    private $detail_table = 'DETAIL_PENGEMBALIAN';

    public function get_all_with_relations()
    {
        $sql = "SELECT 
                    pg.PENGEMBALIAN_ID,
                    pg.PEMINJAMAN_ID,
                    pm.USER_ID,
                    u.NAMA AS NAMA_PEMINJAM,
                    TO_CHAR(pg.TANGGAL_DIKEMBALIKAN, 'DD-MM-YYYY') AS TANGGAL_DIKEMBALIKAN,
                    pg.CATATAN
                FROM {$this->table} pg
                INNER JOIN PEMINJAMAN pm ON pg.PEMINJAMAN_ID = pm.PEMINJAMAN_ID
                INNER JOIN USERS u ON pm.USER_ID = u.USER_ID
                ORDER BY pg.PENGEMBALIAN_ID DESC";

        $query = $this->db->query($sql);
        return $query->result();
    }

    public function get_by_id_with_relations($id)
    {
        $sql = "SELECT 
                    pg.*,
                    pm.USER_ID,
                    u.NAMA AS NAMA_PEMINJAM,
                    u.EMAIL,
                    TO_CHAR(pg.TANGGAL_DIKEMBALIKAN, 'DD-MM-YYYY') AS TGL_DIKEMBALIKAN
                FROM {$this->table} pg
                INNER JOIN PEMINJAMAN pm ON pg.PEMINJAMAN_ID = pm.PEMINJAMAN_ID
                INNER JOIN USERS u ON pm.USER_ID = u.USER_ID
                WHERE pg.PENGEMBALIAN_ID = ?";

        $query = $this->db->query($sql, array($id));
        return $query->row();
    }

    public function get_detail_with_barang($pengembalian_id)
    {
        $sql = "SELECT 
                    dp.*,
                    b.KODE_BARANG,
                    b.NAMA_BARANG,
                    k.NAMA_KONDISI AS KONDISI_SETELAH_NAMA
                FROM {$this->detail_table} dp
                INNER JOIN BARANG b ON dp.BARANG_ID = b.BARANG_ID
                INNER JOIN KONDISI k ON dp.KONDISI_SETELAH = k.KONDISI_ID
                WHERE dp.PENGEMBALIAN_ID = ?";

        $query = $this->db->query($sql, array($pengembalian_id));
        return $query->result();
    }

    public function insert($data)
    {
        $sql_seq = "SELECT PENGEMBALIAN_SEQ.NEXTVAL AS NEXT_ID FROM DUAL";
        $query_seq = $this->db->query($sql_seq);
        $row = $query_seq->row();
        $next_id = $row->NEXT_ID;

        $sql = "INSERT INTO {$this->table} 
                (PENGEMBALIAN_ID, PEMINJAMAN_ID, TANGGAL_DIKEMBALIKAN, CATATAN)
                VALUES (?, ?, TO_DATE(?, 'YYYY-MM-DD'), ?)";

        $result = $this->db->query($sql, array(
            $next_id,
            $data['peminjaman_id'],
            $data['tanggal_dikembalikan'],
            $data['catatan']
        ));

        return $result ? $next_id : false;
    }

    public function insert_detail($data)
    {
        $sql = "INSERT INTO {$this->detail_table} 
                (DETAIL_PENGEMBALIAN_ID, PENGEMBALIAN_ID, BARANG_ID, JUMLAH_KEMBALI, KONDISI_SETELAH)
                VALUES (DETAIL_PENGEMBALIAN_SEQ.NEXTVAL, ?, ?, ?, ?)";

        return $this->db->query($sql, array(
            $data['pengembalian_id'],
            $data['barang_id'],
            $data['jumlah_kembali'],
            $data['kondisi_setelah']
        ));
    }
}
