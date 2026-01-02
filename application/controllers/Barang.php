<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Barang extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Barang_model');
        $this->load->model('Kategori_model');
        $this->load->model('Lokasi_model');
        $this->load->model('Kondisi_model');
        $this->load->model('Log_model');
        $this->load->library('form_validation');

        check_role(['Admin', 'Petugas Inventaris']);
    }

    public function index()
    {
        $data['title'] = 'Data Barang';
        $data['barang'] = $this->Barang_model->get_all_with_relations();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('barang/index', $data);
        $this->load->view('templates/footer');
    }

    public function tambah()
    {
        $this->form_validation->set_rules('kode_barang', 'Kode Barang', 'required|trim|is_unique[BARANG.KODE_BARANG]');
        $this->form_validation->set_rules('nama_barang', 'Nama Barang', 'required|trim');
        $this->form_validation->set_rules('kategori_id', 'Kategori', 'required');
        $this->form_validation->set_rules('lokasi_id', 'Lokasi', 'required');
        $this->form_validation->set_rules('kondisi_id', 'Kondisi', 'required');
        $this->form_validation->set_rules('jumlah', 'Jumlah', 'required|numeric');
        $this->form_validation->set_rules('tanggal_perolehan', 'Tanggal Perolehan', 'required');

        if ($this->form_validation->run() == FALSE) {
            $data['title'] = 'Tambah Barang';
            $data['kategori'] = $this->Kategori_model->get_all();
            $data['lokasi'] = $this->Lokasi_model->get_all();
            $data['kondisi'] = $this->Kondisi_model->get_all();

            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar');
            $this->load->view('barang/form', $data);
            $this->load->view('templates/footer');
        } else {
            $insert_data = array(
                'kode_barang'       => $this->input->post('kode_barang', TRUE),
                'nama_barang'       => $this->input->post('nama_barang', TRUE),
                'kategori_id'       => $this->input->post('kategori_id', TRUE),
                'lokasi_id'         => $this->input->post('lokasi_id', TRUE),
                'kondisi_id'        => $this->input->post('kondisi_id', TRUE),
                'jumlah'            => $this->input->post('jumlah', TRUE),
                'tanggal_perolehan' => $this->input->post('tanggal_perolehan', TRUE),
                'status_barang'     => 'Tersedia'
            );

            if ($this->Barang_model->insert($insert_data)) {
                $this->Log_model->insert_log(
                    get_user_id(),
                    NULL,
                    NULL,
                    NULL,
                    'Menambah barang: ' . $insert_data['nama_barang']
                );

                $this->session->set_flashdata('success', 'Data barang berhasil ditambahkan');
            } else {
                $this->session->set_flashdata('error', 'Gagal menambahkan data barang');
            }
            redirect('barang');
        }
    }

    public function edit($id)
    {
        $this->form_validation->set_rules('nama_barang', 'Nama Barang', 'required|trim');
        $this->form_validation->set_rules('kategori_id', 'Kategori', 'required');
        $this->form_validation->set_rules('lokasi_id', 'Lokasi', 'required');
        $this->form_validation->set_rules('kondisi_id', 'Kondisi', 'required');
        $this->form_validation->set_rules('jumlah', 'Jumlah', 'required|numeric');

        if ($this->form_validation->run() == FALSE) {
            $data['title'] = 'Edit Barang';
            $data['barang'] = $this->Barang_model->get_by_id($id);
            $data['kategori'] = $this->Kategori_model->get_all();
            $data['lokasi'] = $this->Lokasi_model->get_all();
            $data['kondisi'] = $this->Kondisi_model->get_all();

            if (!$data['barang']) {
                show_404();
            }

            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar');
            $this->load->view('barang/form', $data);
            $this->load->view('templates/footer');
        } else {
            $update_data = array(
                'nama_barang'       => $this->input->post('nama_barang', TRUE),
                'kategori_id'       => $this->input->post('kategori_id', TRUE),
                'lokasi_id'         => $this->input->post('lokasi_id', TRUE),
                'kondisi_id'        => $this->input->post('kondisi_id', TRUE),
                'jumlah'            => $this->input->post('jumlah', TRUE),
                'tanggal_perolehan' => $this->input->post('tanggal_perolehan', TRUE),
                'status_barang'     => $this->input->post('status_barang', TRUE)
            );

            if ($this->Barang_model->update($id, $update_data)) {
                $this->Log_model->insert_log(
                    get_user_id(),
                    NULL,
                    NULL,
                    $id,
                    'Mengubah barang ID: ' . $id
                );

                $this->session->set_flashdata('success', 'Data barang berhasil diubah');
            } else {
                $this->session->set_flashdata('error', 'Gagal mengubah data barang');
            }
            redirect('barang');
        }
    }

    public function hapus($id)
    {
        $barang = $this->Barang_model->get_by_id($id);

        if (!$barang) {
            show_404();
        }

        if ($this->Barang_model->delete($id)) {
            $this->Log_model->insert_log(
                get_user_id(),
                NULL,
                NULL,
                $id,
                'Menghapus barang: ' . $barang->NAMA_BARANG
            );

            $this->session->set_flashdata('success', 'Data barang berhasil dihapus');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus data barang');
        }
        redirect('barang');
    }
}
