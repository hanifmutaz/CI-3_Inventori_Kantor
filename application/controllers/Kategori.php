<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Kategori extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Kategori_model');
        $this->load->model('Log_model');
        $this->load->library('form_validation');

        // Cek login dan role
        check_role(['Admin', 'Petugas Inventaris']);
    }

    public function index()
    {
        $data['title'] = 'Data Kategori';
        $data['kategori'] = $this->Kategori_model->get_all();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('kategori/index', $data);
        $this->load->view('templates/footer');
    }

    public function tambah()
    {
        $this->form_validation->set_rules('nama_kategori', 'Nama Kategori', 'required|trim');

        if ($this->form_validation->run() == FALSE) {
            $data['title'] = 'Tambah Kategori';
            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar');
            $this->load->view('kategori/form');
            $this->load->view('templates/footer');
        } else {
            $insert_data = array(
                'nama_kategori' => $this->input->post('nama_kategori', TRUE),
                'keterangan'    => $this->input->post('keterangan', TRUE)
            );

            if ($this->Kategori_model->insert($insert_data)) {
                // Log aktivitas
                $this->Log_model->insert_log(
                    get_user_id(),
                    NULL,
                    NULL,
                    NULL,
                    'Menambah kategori: ' . $insert_data['nama_kategori']
                );

                $this->session->set_flashdata('success', 'Data kategori berhasil ditambahkan');
            } else {
                $this->session->set_flashdata('error', 'Gagal menambahkan data kategori');
            }
            redirect('kategori');
        }
    }

    public function edit($id)
    {
        $this->form_validation->set_rules('nama_kategori', 'Nama Kategori', 'required|trim');

        if ($this->form_validation->run() == FALSE) {
            $data['title'] = 'Edit Kategori';
            $data['kategori'] = $this->Kategori_model->get_by_id($id);

            if (!$data['kategori']) {
                show_404();
            }

            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar');
            $this->load->view('kategori/form', $data);
            $this->load->view('templates/footer');
        } else {
            $update_data = array(
                'nama_kategori' => $this->input->post('nama_kategori', TRUE),
                'keterangan'    => $this->input->post('keterangan', TRUE)
            );

            if ($this->Kategori_model->update($id, $update_data)) {
                // Log aktivitas
                $this->Log_model->insert_log(
                    get_user_id(),
                    NULL,
                    NULL,
                    NULL,
                    'Mengubah kategori ID: ' . $id
                );

                $this->session->set_flashdata('success', 'Data kategori berhasil diubah');
            } else {
                $this->session->set_flashdata('error', 'Gagal mengubah data kategori');
            }
            redirect('kategori');
        }
    }

    public function hapus($id)
    {
        $kategori = $this->Kategori_model->get_by_id($id);

        if (!$kategori) {
            show_404();
        }

        if ($this->Kategori_model->delete($id)) {
            // Log aktivitas
            $this->Log_model->insert_log(
                get_user_id(),
                NULL,
                NULL,
                NULL,
                'Menghapus kategori: ' . $kategori->NAMA_KATEGORI
            );

            $this->session->set_flashdata('success', 'Data kategori berhasil dihapus');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus data kategori');
        }
        redirect('kategori');
    }
}
