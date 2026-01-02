<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Barang_model');
        $this->load->model('Peminjaman_model');
        $this->load->model('Pengembalian_model');
        $this->load->model('Log_model');

        is_logged_in();
    }

    public function index()
    {
        $data['title'] = 'Dashboard';

        // Statistik untuk Admin & Petugas
        if (in_array(get_role_name(), ['Admin', 'Petugas Inventaris'])) {
            $data['total_barang'] = $this->get_total_barang();
            $data['total_peminjaman_aktif'] = $this->get_total_peminjaman_aktif();
            $data['total_pengembalian'] = $this->get_total_pengembalian();
            $data['barang_stok_menipis'] = $this->get_barang_stok_menipis();
        }

        // Data untuk user biasa
        $data['peminjaman_user'] = $this->Peminjaman_model->get_by_user(get_user_id());
        $data['log_aktivitas'] = $this->Log_model->get_by_user(get_user_id(), 10);

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('dashboard/index', $data);
        $this->load->view('templates/footer');
    }

    private function get_total_barang()
    {
        $sql = "SELECT COUNT(*) AS TOTAL FROM BARANG";
        $query = $this->db->query($sql);
        return $query->row()->TOTAL;
    }

    private function get_total_peminjaman_aktif()
    {
        $sql = "SELECT COUNT(*) AS TOTAL FROM PEMINJAMAN WHERE STATUS_PEMINJAMAN = 'Dipinjam'";
        $query = $this->db->query($sql);
        return $query->row()->TOTAL;
    }

    private function get_total_pengembalian()
    {
        $sql = "SELECT COUNT(*) AS TOTAL FROM PENGEMBALIAN";
        $query = $this->db->query($sql);
        return $query->row()->TOTAL;
    }

    private function get_barang_stok_menipis()
    {
        $sql = "
                SELECT *
                FROM (
                    SELECT KODE_BARANG, NAMA_BARANG, JUMLAH
                    FROM BARANG
                    WHERE JUMLAH <= 5
                    AND JUMLAH > 0
                    ORDER BY JUMLAH ASC
                )
                WHERE ROWNUM <= 5
            ";
        // $sql = "SELECT KODE_BARANG, NAMA_BARANG, JUMLAH 
        //         FROM BARANG 
        //         WHERE JUMLAH <= 5 AND JUMLAH > 0
        //         ORDER BY JUMLAH ASC 
        //         FETCH FIRST 5 ROWS ONLY";
        $query = $this->db->query($sql);
        return $query->result();
    }
}
