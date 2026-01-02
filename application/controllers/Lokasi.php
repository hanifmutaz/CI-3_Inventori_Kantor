<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Lokasi extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Lokasi_model');
        $this->load->model('Log_model');
        $this->load->library('form_validation');

        check_role(['Admin', 'Petugas Inventaris']);
    }

    public function index()
    {
        $data['title'] = 'Data Lokasi';
        $data['lokasi'] = $this->Lokasi_model->get_all();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('lokasi/index', $data);
        $this->load->view('templates/footer');
    }

    public function tambah()
    {
        $this->form_validation->set_rules('nama_lokasi', 'Nama Lokasi', 'required|trim');
        $this->form_validation->set_rules('lantai', 'Lantai', 'required|numeric');

        if ($this->form_validation->run() == FALSE) {
            $data['title'] = 'Tambah Lokasi';
            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar');
            $this->load->view('lokasi/form');
            $this->load->view('templates/footer');
        } else {
            $insert_data = array(
                'nama_lokasi' => $this->input->post('nama_lokasi', TRUE),
                'lantai'      => $this->input->post('lantai', TRUE),
                'keterangan'  => $this->input->post('keterangan', TRUE)
            );

            if ($this->Lokasi_model->insert($insert_data)) {
                $this->Log_model->insert_log(
                    get_user_id(),
                    NULL,
                    NULL,
                    NULL,
                    'Menambah lokasi: ' . $insert_data['nama_lokasi']
                );
                $this->session->set_flashdata('success', 'Data lokasi berhasil ditambahkan');
            } else {
                $this->session->set_flashdata('error', 'Gagal menambahkan data lokasi');
            }
            redirect('lokasi');
        }
    }

    public function edit($id)
    {
        $this->form_validation->set_rules('nama_lokasi', 'Nama Lokasi', 'required|trim');
        $this->form_validation->set_rules('lantai', 'Lantai', 'required|numeric');

        if ($this->form_validation->run() == FALSE) {
            $data['title'] = 'Edit Lokasi';
            $data['lokasi'] = $this->Lokasi_model->get_by_id($id);

            if (!$data['lokasi']) {
                show_404();
            }

            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar');
            $this->load->view('lokasi/form', $data);
            $this->load->view('templates/footer');
        } else {
            $update_data = array(
                'nama_lokasi' => $this->input->post('nama_lokasi', TRUE),
                'lantai'      => $this->input->post('lantai', TRUE),
                'keterangan'  => $this->input->post('keterangan', TRUE)
            );

            if ($this->Lokasi_model->update($id, $update_data)) {
                $this->Log_model->insert_log(
                    get_user_id(),
                    NULL,
                    NULL,
                    NULL,
                    'Mengubah lokasi ID: ' . $id
                );
                $this->session->set_flashdata('success', 'Data lokasi berhasil diubah');
            } else {
                $this->session->set_flashdata('error', 'Gagal mengubah data lokasi');
            }
            redirect('lokasi');
        }
    }

    public function hapus($id)
    {
        $lokasi = $this->Lokasi_model->get_by_id($id);

        if (!$lokasi) {
            show_404();
        }

        if ($this->Lokasi_model->delete($id)) {
            $this->Log_model->insert_log(
                get_user_id(),
                NULL,
                NULL,
                NULL,
                'Menghapus lokasi: ' . $lokasi->NAMA_LOKASI
            );
            $this->session->set_flashdata('success', 'Data lokasi berhasil dihapus');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus data lokasi');
        }
        redirect('lokasi');
    }
}
