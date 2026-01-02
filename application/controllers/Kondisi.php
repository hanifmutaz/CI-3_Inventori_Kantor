<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Kondisi extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Kondisi_model');
        $this->load->model('Log_model');
        $this->load->library('form_validation');

        check_role(['Admin', 'Petugas Inventaris']);
    }

    public function index()
    {
        $data['title'] = 'Data Kondisi';
        $data['kondisi'] = $this->Kondisi_model->get_all();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('kondisi/index', $data);
        $this->load->view('templates/footer');
    }

    public function tambah()
    {
        $this->form_validation->set_rules('nama_kondisi', 'Nama Kondisi', 'required|trim');

        if ($this->form_validation->run() == FALSE) {
            $data['title'] = 'Tambah Kondisi';
            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar');
            $this->load->view('kondisi/form');
            $this->load->view('templates/footer');
        } else {
            $insert_data = array(
                'nama_kondisi' => $this->input->post('nama_kondisi', TRUE),
                'keterangan'   => $this->input->post('keterangan', TRUE)
            );

            if ($this->Kondisi_model->insert($insert_data)) {
                $this->Log_model->insert_log(
                    get_user_id(),
                    NULL,
                    NULL,
                    NULL,
                    'Menambah kondisi: ' . $insert_data['nama_kondisi']
                );
                $this->session->set_flashdata('success', 'Data kondisi berhasil ditambahkan');
            } else {
                $this->session->set_flashdata('error', 'Gagal menambahkan data kondisi');
            }
            redirect('kondisi');
        }
    }

    public function edit($id)
    {
        $this->form_validation->set_rules('nama_kondisi', 'Nama Kondisi', 'required|trim');

        if ($this->form_validation->run() == FALSE) {
            $data['title'] = 'Edit Kondisi';
            $data['kondisi'] = $this->Kondisi_model->get_by_id($id);

            if (!$data['kondisi']) {
                show_404();
            }

            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar');
            $this->load->view('kondisi/form', $data);
            $this->load->view('templates/footer');
        } else {
            $update_data = array(
                'nama_kondisi' => $this->input->post('nama_kondisi', TRUE),
                'keterangan'   => $this->input->post('keterangan', TRUE)
            );

            if ($this->Kondisi_model->update($id, $update_data)) {
                $this->Log_model->insert_log(
                    get_user_id(),
                    NULL,
                    NULL,
                    NULL,
                    'Mengubah kondisi ID: ' . $id
                );
                $this->session->set_flashdata('success', 'Data kondisi berhasil diubah');
            } else {
                $this->session->set_flashdata('error', 'Gagal mengubah data kondisi');
            }
            redirect('kondisi');
        }
    }

    public function hapus($id)
    {
        kondisi = $this->Kondisi_model->get_by_id(
            id
        );
        if (!$kondisi) {
            show_404();
        }

        if ($this->Kondisi_model->delete($id)) {
            $this->Log_model->insert_log(
                get_user_id(),
                NULL,
                NULL,
                NULL,
                'Menghapus kondisi: ' . $kondisi->NAMA_KONDISI
            );
            $this->session->set_flashdata('success', 'Data kondisi berhasil dihapus');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus data kondisi');
        }
        redirect('kondisi');
    }
}
