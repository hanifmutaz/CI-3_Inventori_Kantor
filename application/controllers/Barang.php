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
        // $this->form_validation->set_rules('nama_barang', 'Nama Barang', 'required|trim');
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
            // AMBIL DATA DARI POST
            $nama_barang = $this->input->post('nama_barang', TRUE);
            $kategori_id = $this->input->post('kategori_id', TRUE);
            $lokasi_id = $this->input->post('lokasi_id', TRUE);
            $kondisi_id = $this->input->post('kondisi_id', TRUE);
            $jumlah = $this->input->post('jumlah', TRUE);
            $tanggal_perolehan = $this->input->post('tanggal_perolehan', TRUE);

            // CEK APAKAH BARANG SUDAH ADA (NAMA + KATEGORI + LOKASI)
            $barang_exist = $this->db->where([
                'NAMA_BARANG' => $nama_barang,
                'KATEGORI_ID' => $kategori_id,
                'LOKASI_ID'   => $lokasi_id
            ])->get('BARANG')->row();

            if ($barang_exist) {
                // BARANG SUDAH ADA → TAMBAH STOK
                $this->Barang_model->update_stock(
                    $barang_exist->BARANG_ID,
                    $jumlah,
                    'add'
                );

                $this->Log_model->insert_log(
                    get_user_id(),
                    'Menambah stok barang: ' . $barang_exist->NAMA_BARANG . ' (+' . $jumlah . ')',
                    $barang_exist->BARANG_ID,
                    NULL,
                    NULL,
                );

                $this->session->set_flashdata(
                    'success',
                    'Barang sudah ada. Stok berhasil ditambahkan (+' . $jumlah . '). Total sekarang: ' . ($barang_exist->JUMLAH + $jumlah)
                );
                redirect('barang');
            }

            // BARANG BELUM ADA → GENERATE KODE & INSERT BARU
            $kode_barang = $this->Barang_model->generate_kode_barang($kategori_id);

            if (!$kode_barang) {
                $this->session->set_flashdata('error', 'Gagal generate kode barang');
                redirect('barang/tambah');
            }

            $insert_data = array(
                'kode_barang'       => $kode_barang,
                'nama_barang'       => $nama_barang,
                'kategori_id'       => $kategori_id,
                'lokasi_id'         => $lokasi_id,
                'kondisi_id'        => $kondisi_id,
                'jumlah'            => $jumlah,
                'tanggal_perolehan' => $tanggal_perolehan,
                'status_barang'     => 'Tersedia'
            );

            if ($this->Barang_model->insert($insert_data)) {
                $this->Log_model->insert_log(
                    get_user_id(),
                    'Menambah barang baru: ' . $insert_data['nama_barang'] . ' dengan kode ' . $kode_barang,
                    $last_id,
                    NULL,
                    NULL
                );

                $this->session->set_flashdata('success', 'Data barang berhasil ditambahkan');
            } else {
                $this->session->set_flashdata('error', 'Gagal menambahkan data barang');
            }
            redirect('barang');
        }
    }

    // public function tambah()
    // {
    //     // $this->form_validation->set_rules('kode_barang', 'Kode Barang', 'required|trim|is_unique[BARANG.KODE_BARANG]');
    //     $this->form_validation->set_rules('nama_barang', 'Nama Barang', 'required|trim');
    //     $this->form_validation->set_rules('kategori_id', 'Kategori', 'required');
    //     $this->form_validation->set_rules('lokasi_id', 'Lokasi', 'required');
    //     $this->form_validation->set_rules('kondisi_id', 'Kondisi', 'required');
    //     $this->form_validation->set_rules('jumlah', 'Jumlah', 'required|numeric');
    //     $this->form_validation->set_rules('tanggal_perolehan', 'Tanggal Perolehan', 'required');

    //     if ($this->form_validation->run() == FALSE) {
    //         $data['title'] = 'Tambah Barang';
    //         $data['kategori'] = $this->Kategori_model->get_all();
    //         $data['lokasi'] = $this->Lokasi_model->get_all();
    //         $data['kondisi'] = $this->Kondisi_model->get_all();

    //         $this->load->view('templates/header', $data);
    //         $this->load->view('templates/sidebar');
    //         $this->load->view('barang/form', $data);
    //         $this->load->view('templates/footer');
    //     } else {

    //         $insert_data = array(
    //             // 'kode_barang'       => $this->input->post('kode_barang', TRUE),
    //             // 'kode_barang'       => $kode_barang,
    //             'nama_barang'       => $this->input->post('nama_barang', TRUE),
    //             'kategori_id'       => $this->input->post('kategori_id', TRUE),
    //             'lokasi_id'         => $this->input->post('lokasi_id', TRUE),
    //             'kondisi_id'        => $this->input->post('kondisi_id', TRUE),
    //             'jumlah'            => $this->input->post('jumlah', TRUE),
    //             'tanggal_perolehan' => $this->input->post('tanggal_perolehan', TRUE),
    //             'status_barang'     => 'Tersedia'
    //         );

    //         $barang_exist = $this->db->where([
    //             'NAMA_BARANG' => $nama_barang,
    //             'KATEGORI_ID' => $kategori_id,
    //             'LOKASI_ID'   => $lokasi_id
    //         ])->get('BARANG')->row();

    //         if ($barang_exist) {
    //             // BARANG SUDAH ADA → TAMBAH STOK
    //             $this->Barang_model->update_stock(
    //                 $barang_exist->BARANG_ID,
    //                 $jumlah,
    //                 'add'
    //             );

    //             $this->Log_model->insert_log(
    //                 get_user_id(),
    //                 NULL,
    //                 NULL,
    //                 $barang_exist->BARANG_ID,
    //                 'Menambah stok barang: ' . $barang_exist->NAMA_BARANG . ' (+' . $jumlah . ')'
    //             );

    //             $this->session->set_flashdata(
    //                 'success',
    //                 'Barang sudah ada. Stok berhasil ditambahkan.'
    //             );
    //             redirect('barang');
    //         }

    //         // CEK KODE BARANG SUDAH ADA ATAU BELUM
    //         // $cek = $this->db
    //         //     ->where('KODE_BARANG', $insert_data['kode_barang'])
    //         //     ->get('BARANG')
    //         //     ->row();

    //         // if ($cek) {
    //         //     $this->session->set_flashdata(
    //         //         'error',
    //         //         'Kode barang sudah ada. Gunakan menu Tambah Stok.'
    //         //     );
    //         //     redirect('barang');
    //         // }

    //         $kode_barang = $this->Barang_model->generate_kode_barang(
    //             $this->input->post('kategori_id', TRUE)
    //         );

    //         if (!$kode_barang) {
    //             $this->session->set_flashdata('error', 'Gagal generate kode barang');
    //             redirect('barang/tambah');
    //         }

    //         $insert_data = array(
    //             'kode_barang'       => $kode_barang,
    //             'nama_barang'       => $nama_barang,
    //             'kategori_id'       => $kategori_id,
    //             'lokasi_id'         => $lokasi_id,
    //             'kondisi_id'        => $kondisi_id,
    //             'jumlah'            => $jumlah,
    //             'tanggal_perolehan' => $this->input->post('tanggal_perolehan', TRUE),
    //             'status_barang'     => 'Tersedia'
    //         );


    //         if ($this->Barang_model->insert($insert_data)) {
    //             $this->Log_model->insert_log(
    //                 get_user_id(),
    //                 NULL,
    //                 NULL,
    //                 NULL,
    //                 'Menambah barang: ' . $insert_data['nama_barang']
    //             );

    //             $this->session->set_flashdata('success', 'Data barang berhasil ditambahkan');
    //         } else {
    //             $this->session->set_flashdata('error', 'Gagal menambahkan data barang');
    //         }
    //         redirect('barang');
    //     }
    // }

    public function tambah_stok($id)
    {
        $barang = $this->Barang_model->get_by_id($id);

        if (!$barang) {
            show_404();
        }

        $this->form_validation->set_rules('jumlah', 'Jumlah', 'required|numeric|greater_than[0]');

        if ($this->form_validation->run() == FALSE) {
            $data['title']  = 'Tambah Stok Barang';
            $data['barang'] = $barang;

            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar');
            $this->load->view('barang/tambah_stok', $data);
            $this->load->view('templates/footer');
        } else {
            $jumlah = $this->input->post('jumlah', TRUE);

            $this->Barang_model->update_stock($id, $jumlah, 'add');

            $this->Log_model->insert_log(
                get_user_id(),
                'Menambah stok barang: ' . $barang->NAMA_BARANG . ' (+' . $jumlah . ')',
                $id,
                NULL,
                NULL
            );

            $this->session->set_flashdata('success', 'Stok barang berhasil ditambahkan');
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
                    'Mengubah barang ID: ' . $id,
                    $id,
                    NULL,
                    NULL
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
                'Menghapus barang: ' . $barang->NAMA_BARANG,
                $id,
                NULL,
                NULL
            );

            $this->session->set_flashdata('success', 'Data barang berhasil dihapus');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus data barang');
        }
        redirect('barang');
    }

    public function cleanup_duplicates()
    {
        // Validasi role - cek berdasarkan ROLE_ID
        $role_id = $this->session->userdata('role_id'); // atau 'role' tergantung session kamu

        // Kalau role_id bukan 1 (Admin), tolak akses
        if ($role_id != 1) {
            $this->session->set_flashdata(
                'error',
                'Akses ditolak! Hanya Admin yang dapat menjalankan fitur ini.'
            );
            redirect('barang');
            return;
        }

        // Load model
        $this->load->model('Barang_model');

        // Jalankan merge duplicates
        $result = $this->Barang_model->merge_duplicates();

        // Set flashdata berdasarkan hasil
        if ($result['success']) {
            if ($result['merged'] > 0) {
                $message = 'Berhasil menggabungkan ' . $result['merged'] . ' data duplikat.';
                if ($result['total_qty'] > 0) {
                    $message .= ' Total stok yang digabung: ' . $result['total_qty'];
                }
                $this->session->set_flashdata('success', $message);
            } else {
                $this->session->set_flashdata('info', 'Tidak ada data duplikat yang ditemukan.');
            }
        } else {
            $this->session->set_flashdata('error', 'Gagal menggabungkan data duplikat');
        }

        redirect('barang');
    }
}
