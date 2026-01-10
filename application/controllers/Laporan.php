<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Laporan extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Barang_model');
        $this->load->model('Peminjaman_model');
        $this->load->model('Pengembalian_model');
        $this->load->library('form_validation');

        check_role(['Admin', 'Kepala Bagian']);
    }

    public function index()
    {
        $data['title'] = 'Laporan';

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('laporan/index', $data);
        $this->load->view('templates/footer');
    }

    public function barang()
    {
        $data['title'] = 'Laporan Data Barang';
        $data['barang'] = $this->Barang_model->get_all_with_relations();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('laporan/barang', $data);
        $this->load->view('templates/footer');
    }

    public function peminjaman()
    {
        $this->form_validation->set_rules('tanggal_dari', 'Tanggal Dari', 'required');
        $this->form_validation->set_rules('tanggal_sampai', 'Tanggal Sampai', 'required');

        if ($this->form_validation->run() == FALSE) {
            $data['title'] = 'Laporan Peminjaman';
            $data['peminjaman'] = array();

            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar');
            $this->load->view('laporan/peminjaman', $data);
            $this->load->view('templates/footer');
        } else {
            $tanggal_dari = $this->input->post('tanggal_dari', TRUE);
            $tanggal_sampai = $this->input->post('tanggal_sampai', TRUE);

            $data['title'] = 'Laporan Peminjaman';
            $data['tanggal_dari'] = $tanggal_dari;
            $data['tanggal_sampai'] = $tanggal_sampai;
            $data['peminjaman'] = $this->get_peminjaman_by_periode($tanggal_dari, $tanggal_sampai);

            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar');
            $this->load->view('laporan/peminjaman', $data);
            $this->load->view('templates/footer');
        }
    }

    public function pengembalian()
    {
        $this->form_validation->set_rules('tanggal_dari', 'Tanggal Dari', 'required');
        $this->form_validation->set_rules('tanggal_sampai', 'Tanggal Sampai', 'required');

        if ($this->form_validation->run() == FALSE) {
            $data['title'] = 'Laporan Pengembalian';
            $data['pengembalian'] = array();

            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar');
            $this->load->view('laporan/pengembalian', $data);
            $this->load->view('templates/footer');
        } else {
            $tanggal_dari = $this->input->post('tanggal_dari', TRUE);
            $tanggal_sampai = $this->input->post('tanggal_sampai', TRUE);

            $data['title'] = 'Laporan Pengembalian';
            $data['tanggal_dari'] = $tanggal_dari;
            $data['tanggal_sampai'] = $tanggal_sampai;
            $data['pengembalian'] = $this->get_pengembalian_by_periode($tanggal_dari, $tanggal_sampai);

            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar');
            $this->load->view('laporan/pengembalian', $data);
            $this->load->view('templates/footer');
        }
    }

    public function print_barang()
    {
        $data['title'] = 'Laporan Data Barang';
        $data['barang'] = $this->Barang_model->get_all_with_relations();

        $this->load->view('laporan/print_barang', $data);
    }

    public function print_peminjaman()
    {
        $tanggal_dari = $this->input->get('dari');
        $tanggal_sampai = $this->input->get('sampai');

        $data['title'] = 'Laporan Peminjaman';
        $data['tanggal_dari'] = $tanggal_dari;
        $data['tanggal_sampai'] = $tanggal_sampai;
        $data['peminjaman'] = $this->get_peminjaman_by_periode($tanggal_dari, $tanggal_sampai);

        $this->load->view('laporan/print_peminjaman', $data);
    }

    public function print_pengembalian()
    {
        $tanggal_dari = $this->input->get('dari');
        $tanggal_sampai = $this->input->get('sampai');

        $data['title'] = 'Laporan Pengembalian';
        $data['tanggal_dari'] = $tanggal_dari;
        $data['tanggal_sampai'] = $tanggal_sampai;
        $data['pengembalian'] = $this->get_pengembalian_by_periode($tanggal_dari, $tanggal_sampai);

        $this->load->view('laporan/print_pengembalian', $data);
    }

    private function get_peminjaman_by_periode($dari, $sampai)
    {
        $sql = "SELECT 
                    p.PEMINJAMAN_ID,
                    p.USER_ID,
                    u.NAMA AS NAMA_PEMINJAM,
                    TO_CHAR(p.TANGGAL_PINJAM, 'DD-MM-YYYY') AS TANGGAL_PINJAM,
                    TO_CHAR(p.TANGGAL_KEMBALI, 'DD-MM-YYYY') AS TANGGAL_KEMBALI,
                    p.STATUS_PEMINJAMAN
                FROM PEMINJAMAN p
                INNER JOIN USERS u ON p.USER_ID = u.USER_ID
                WHERE p.TANGGAL_PINJAM BETWEEN TO_DATE(?, 'YYYY-MM-DD') 
                      AND TO_DATE(?, 'YYYY-MM-DD')
                ORDER BY p.PEMINJAMAN_ID DESC";

        $query = $this->db->query($sql, array($dari, $sampai));
        return $query->result();
    }

    private function get_pengembalian_by_periode($dari, $sampai)
    {
        $sql = "SELECT 
                    pg.PENGEMBALIAN_ID,
                    pg.PEMINJAMAN_ID,
                    pm.USER_ID,
                    u.NAMA AS NAMA_PEMINJAM,
                    TO_CHAR(pg.TANGGAL_DIKEMBALIKAN, 'DD-MM-YYYY') AS TANGGAL_DIKEMBALIKAN,
                    pg.CATATAN
                FROM PENGEMBALIAN pg
                INNER JOIN PEMINJAMAN pm ON pg.PEMINJAMAN_ID = pm.PEMINJAMAN_ID
                INNER JOIN USERS u ON pm.USER_ID = u.USER_ID
                WHERE pg.TANGGAL_DIKEMBALIKAN BETWEEN TO_DATE(?, 'YYYY-MM-DD') 
                      AND TO_DATE(?, 'YYYY-MM-DD')
                ORDER BY pg.PENGEMBALIAN_ID DESC";

        $query = $this->db->query($sql, array($dari, $sampai));
        return $query->result();
    }
}
