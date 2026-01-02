<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Log_model extends CI_Model
{

    private $table = 'LOG_AKTIVITAS';

    public function insert_log($user_id, $aktivitas, $barang_id = null, $peminjaman_id = null, $pengembalian_id = null)
    {
        $sql = "
        INSERT INTO LOG_AKTIVITAS
        (LOG_ID, USER_ID, PEMINJAMAN_ID, PENGEMBALIAN_ID, BARANG_ID, AKTIVITAS, WAKTU)
        VALUES
        (LOG_SEQ.NEXTVAL, ?, ?, ?, ?, ?, SYSTIMESTAMP)
    ";

        return $this->db->query($sql, [
            (int)$user_id,
            $peminjaman_id,
            $pengembalian_id,
            $barang_id,
            $aktivitas
        ]);
    }

    // public function insert_log(
    //     $user_id,
    //     $aktivitas,
    //     $peminjaman_id = NULL,
    //     $pengembalian_id = NULL,
    //     $barang_id = NULL
    // ) {
    //     $sql = "INSERT INTO {$this->table} 
    //             (LOG_ID, USER_ID, PEMINJAMAN_ID, PENGEMBALIAN_ID, BARANG_ID, AKTIVITAS, WAKTU)
    //             VALUES (LOG_SEQ.NEXTVAL, ?, ?, ?, ?, ?, SYSTIMESTAMP)";

    //     return $this->db->query($sql, array(
    //         $user_id,
    //         $peminjaman_id,
    //         $pengembalian_id,
    //         $barang_id,
    //         $aktivitas
    //     ));
    // }


    public function get_all_with_relations()
    {
        $sql = "SELECT 
                    l.LOG_ID,
                    l.USER_ID,
                    u.NAMA AS NAMA_USER,
                    l.AKTIVITAS,
                    TO_CHAR(l.WAKTU, 'DD-MM-YYYY HH24:MI:SS') AS WAKTU
                FROM {$this->table} l
                INNER JOIN USER u ON l.USER_ID = u.USER_ID
                ORDER BY l.LOG_ID DESC";

        $query = $this->db->query($sql);
        return $query->result();
    }

    // public function get_by_user($user_id, $limit = 50)
    // {
    //     $sql = "SELECT 
    //                 l.LOG_ID,
    //                 l.AKTIVITAS,
    //                 TO_CHAR(l.WAKTU, 'DD-MM-YYYY HH24:MI:SS') AS WAKTU
    //             FROM {$this->table} l
    //             WHERE l.USER_ID = ?
    //             ORDER BY l.LOG_ID DESC
    //             FETCH FIRST ? ROWS ONLY";

    //     $query = $this->db->query($sql, array($user_id, $limit));
    //     return $query->result();
    // }
    public function get_by_user($user_id)
    {
        $sql = "
        SELECT *
        FROM (
            SELECT i.LOG_ID,
                   i.AKTIVITAS,
                   TO_CHAR(i.WAKTU, 'DD-MM-YYYY HH24:MI:SS') AS WAKTU
            FROM LOG_AKTIVITAS i
            WHERE i.USER_ID = ?
            ORDER BY i.LOG_ID DESC
        )
        WHERE ROWNUM <= 10
    ";

        return $this->db->query($sql, [(int)$user_id])->result();
    }
}
