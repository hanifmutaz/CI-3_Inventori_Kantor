<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Log_model extends CI_Model
{

    private $table = 'LOG_AKTIVITAS';

    // FIX: Taruh parameter wajib di depan, optional di belakang
    public function insert_log($user_id, $aktivitas, $peminjaman_id = NULL, $pengembalian_id = NULL, $barang_id = NULL)
    {
        // Validasi user_id
        if (empty($user_id) || !is_numeric($user_id)) {
            log_message('error', 'Log Error: Invalid user_id = ' . $user_id);
            return false;
        }

        $sql = "INSERT INTO {$this->table} 
                (LOG_ID, USER_ID, PEMINJAMAN_ID, PENGEMBALIAN_ID, BARANG_ID, AKTIVITAS, WAKTU)
                VALUES (LOG_SEQ.NEXTVAL, ?, ?, ?, ?, ?, SYSTIMESTAMP)";

        return $this->db->query($sql, array(
            $user_id,
            $peminjaman_id,
            $pengembalian_id,
            $barang_id,
            $aktivitas
        ));
    }

    public function get_all_with_relations()
    {
        $sql = "SELECT 
                    l.LOG_ID,
                    l.USER_ID,
                    u.NAMA AS NAMA_USER,
                    l.AKTIVITAS,
                    TO_CHAR(l.WAKTU, 'DD-MM-YYYY HH24:MI:SS') AS WAKTU
                FROM {$this->table} l
                INNER JOIN USERS u ON l.USER_ID = u.USER_ID
                ORDER BY l.LOG_ID DESC";

        $query = $this->db->query($sql);
        return $query->result();
    }

    public function get_by_user($user_id)
    {
        $sql = "
        SELECT *
        FROM (
            SELECT I.LOG_ID,
                   I.AKTIVITAS,
                   TO_CHAR(I.WAKTU, 'DD-MM-YYYY HH24:MI:SS') AS WAKTU
            FROM LOG_AKTIVITAS I
            WHERE I.USER_ID = ?
            ORDER BY I.LOG_ID DESC
        )
        WHERE ROWNUM <= 10
    ";

        return $this->db->query($sql, [$user_id])->result();
    }
}
