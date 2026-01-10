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

    // public function update_stock($barang_id, $jumlah_perubahan, $operation = 'subtract')
    // {
    //     if ($operation == 'subtract') {
    //         $sql = "UPDATE {$this->table} SET JUMLAH = JUMLAH - ? WHERE BARANG_ID = ?";
    //     } else {
    //         $sql = "UPDATE {$this->table} SET JUMLAH = JUMLAH + ? WHERE BARANG_ID = ?";
    //     }

    //     return $this->db->query($sql, array($jumlah_perubahan, $barang_id));
    // }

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

    public function generate_kode_barang($kategori_id)
    {
        // ambil prefix kategori
        $kategori = $this->db
            ->where('KATEGORI_ID', $kategori_id)
            ->get('KATEGORI')
            ->row();

        if (!$kategori) {
            return null;
        }

        $prefix = strtoupper($kategori->NAMA_KATEGORI); // ATK

        // ambil kode terakhir berdasarkan prefix
        $sql = "
        SELECT MAX(TO_NUMBER(SUBSTR(KODE_BARANG, LENGTH(?) + 1))) AS LAST_NUM
        FROM BARANG
        WHERE KODE_BARANG LIKE ?
    ";

        $query = $this->db->query($sql, [
            $prefix,
            $prefix . '%'
        ])->row();

        $last = $query->LAST_NUM ?? 0;
        $next = $last + 1;

        // format jadi ATK001, ATK002, dst
        return $prefix . str_pad($next, 3, '0', STR_PAD_LEFT);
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
    public function merge_duplicates()
    {
        $this->db->trans_start();

        $merged_count = 0;
        $total_qty = 0;

        // 1. Cari semua barang yang duplikat (nama + kategori + lokasi sama)
        $sql = "
        SELECT 
            NAMA_BARANG, 
            KATEGORI_ID, 
            LOKASI_ID,
            COUNT(*) as JUMLAH_DUPLIKAT,
            MIN(BARANG_ID) as BARANG_ID_UTAMA,
            SUM(JUMLAH) as TOTAL_STOK
        FROM BARANG
        GROUP BY NAMA_BARANG, KATEGORI_ID, LOKASI_ID
        HAVING COUNT(*) > 1
    ";

        $duplicates = $this->db->query($sql)->result();

        foreach ($duplicates as $dup) {
            // 2. Ambil semua barang duplikat
            $items = $this->db->where([
                'NAMA_BARANG' => $dup->NAMA_BARANG,
                'KATEGORI_ID' => $dup->KATEGORI_ID,
                'LOKASI_ID' => $dup->LOKASI_ID
            ])->get('BARANG')->result();

            if (count($items) <= 1) continue;

            $keep_id = $dup->BARANG_ID_UTAMA;
            $total_stock = $dup->TOTAL_STOK;

            // 3. Update stok barang utama dengan total semua duplikat
            $this->db->where('BARANG_ID', $keep_id)
                ->update('BARANG', ['JUMLAH' => $total_stock]);

            // 4. Hapus barang duplikat lainnya
            foreach ($items as $item) {
                if ($item->BARANG_ID != $keep_id) {
                    $this->db->where('BARANG_ID', $item->BARANG_ID)
                        ->delete('BARANG');
                    $merged_count++;
                }
            }

            $total_qty += $total_stock;
        }

        $this->db->trans_complete();

        return [
            'success' => $this->db->trans_status(),
            'merged' => $merged_count,
            'total_qty' => $total_qty
        ];
    }
}
