<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Kelola_toko extends CI_Controller
{
    public function __construct()
    { 
        parent::__construct();
        if (!$this->session->admin_login) {
            $this->session->set_flashdata('warning', 'Silahkan login untuk melanjutkan.');
            redirect(site_url('login'));
        }
        $this->load->model('model_toko');
    }

    public function index($offset = 0)
    {
        $css = array(
            'assets/plugins/datatables/dataTables.bootstrap.css'
        );
        $js = array(
            'assets/plugins/datatables/dataTables.bootstrap.min.js'
        );

        $data['result'] = $this->model_toko->show();
        $data['curr_page'] = ($offset != '') ? $offset + 1 : 1;
        $data['query'] = '';

        $this->load->view('admin/layout/header', array('title' => 'Kelola Toko', 'menu' => 'kelola_toko', 'css' => $css));
        $this->load->view('admin/kelola_toko/list', $data);
        $this->load->view('admin/layout/footer', array('js' => $js));
    }

    public function delete($id_toko = 0)
    {
        $referred_from = $this->agent->referrer();
        if ($id_toko == 0) {
            $this->session->set_flashdata('info', 'Toko tidak ditemukan.');
        } else {
            if ($this->model_toko->delete($id_toko)) {
                $this->session->set_flashdata('sukses', 'Berhasil menghapus Data Toko.');
            } else {
                $this->session->set_flashdata('error', 'Gagal menghapus Data Toko.');
            }
        }
        redirect($referred_from, 'refresh');
    }

    public function tambah()
    {
        // validasi 
        $this->form_validation->set_rules('nama', 'nama', 'trim|required');
        $this->form_validation->set_rules('alamat', 'alamat', 'trim|required');

        if ($this->form_validation->run() == false) {
            $this->load->view('admin/layout/header', array('title' => 'Tambah Toko', 'menu' => 'kelola_toko'));
            $this->load->view('admin/kelola_toko/tambah');
            $this->load->view('admin/layout/footer');
        } else {
            $data['nama'] = $this->input->post('nama');
            $data['alamat'] = $this->input->post('alamat');
            if ($this->model_toko->insert($data)) {
                $this->session->set_flashdata('sukses', 'Berhasil menambah Data Toko.');
            } else {
                $this->session->set_flashdata('error', 'Gagal menambah Data Toko.');
            }
            redirect(site_url('admin/kelola_toko'), 'refresh');
        }
    }

    public function edit($id_toko = 0)
    {
        $data['toko'] = $this->model_toko->get($id_toko);
        if (($id_toko == 0) || (!$data['toko'])) {
            $this->session->set_flashdata('info', 'Toko tidak ditemukan.');
            redirect(site_url('admin/kelola_toko'), 'refresh');
        }

        $data['id_toko'] = $id_toko;
        if ($this->input->post('submit')) {
            $data_edit['nama'] = $this->input->post('nama');
            $data_edit['alamat'] = $this->input->post('alamat');

            if ($data['toko']->nama != $data_edit['nama']) {
                $this->form_validation->set_rules('nama', 'nama', 'trim|required');
            }
            if ($data['toko']->alamat != $data_edit['alamat']) {
                $this->form_validation->set_rules('alamat', 'alamat', 'trim|required');
            }
            if ($this->form_validation->run() == false) {
                $this->load->view('admin/layout/header', array('title' => 'Edit Toko - ' . $data['toko']->nama, 'menu' => 'kelola_toko'));
                $this->load->view('admin/kelola_toko/edit', $data);
                $this->load->view('admin/layout/footer');
            } else {
                if ($this->model_toko->update($id_toko, $data_edit)) {
                    $this->session->set_flashdata('sukses', 'Berhasil mengubah Data Toko.');
                } else {
                    $this->session->set_flashdata('error', 'Gagal mengubah Data Toko.');
                }
                redirect(site_url('admin/kelola_toko'), 'refresh');
            }
        } else {
            $this->load->view('admin/layout/header', array('title' => 'Edit Toko - ' . $data['toko']->nama, 'menu' => 'kelola_toko'));
            $this->load->view('admin/kelola_toko/edit', $data);
            $this->load->view('admin/layout/footer');
        }
    }
}
