<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Kelola_produk extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!$this->session->admin_login) {
            $this->session->set_flashdata('warning', 'Silahkan login untuk melanjutkan.');
            redirect(site_url('login'));
        }
        $this->load->model('model_produk');
    }

    public function index($offset = 0)
    {
        $css = array(
            'assets/plugins/datatables/dataTables.bootstrap.css'
        );
        $js = array(
            'assets/plugins/datatables/dataTables.bootstrap.min.js'
        );

        $data['result'] = $this->model_produk->show();
        $data['curr_page'] = ($offset != '') ? $offset + 1 : 1;
        $data['query'] = '';

        $this->load->view('admin/layout/header', array('title' => 'Kelola Produk', 'menu' => 'kelola_produk', 'css' => $css));
        $this->load->view('admin/master_data/kelola_produk/list', $data);
    }

    public function delete($id_satuan = 0)
    {
        $referred_from = $this->agent->referrer();
        if ($id_satuan == 0) {
            $this->session->set_flashdata('info', 'Satuan tidak ditemukan.');
        } else {
            if ($this->model_produk->delete($id_satuan)) {
                $this->session->set_flashdata('sukses', 'Berhasil menghapus Data Produk.');
            } else {
                $this->session->set_flashdata('error', 'Gagal menghapus Data Produk.');
            }
        }
        redirect($referred_from, 'refresh');
    }

    public function tambah()
    {
        if ($this->input->post('submit')) {
            $this->form_validation->set_rules('nama_produk', 'Nama Produk', 'trim|required');
            if ($this->form_validation->run() == false) {
                $this->load->view('admin/master_data/kelola_produk/tambah');
            } else {
                $data['nama_produk'] = $this->input->post('nama_produk');
                if ($this->model_produk->insert($data)) {
                    $this->session->set_flashdata('sukses', 'Berhasil menambah Data Produk.');
                } else {
                    $this->session->set_flashdata('error', 'Gagal menambah Data Produk.');
                }
                redirect(site_url('admin/master/kelola_produk'), 'refresh');
            }
        } else {
            $this->load->view('admin/layout/header', array('title' => 'Tambah Produk', 'menu' => 'kelola_produk'));
            $this->load->view('admin/master_data/kelola_produk/tambah');
        }
    }

    public function edit($id_satuan = 0)
    {
        $data['satuan'] = $this->model_produk->get($id_satuan);
        if (($id_satuan == 0) || (!$data['satuan'])) {
            $this->session->set_flashdata('info', 'Satuan tidak ditemukan.');
            redirect(site_url('admin/master/kelola_produk'), 'refresh');
        }

        $data['id_satuan'] = $id_satuan;
        if ($this->input->post('submit')) {
            $data_edit['nama_produk'] = $this->input->post('nama_produk');

            // validasi
            if ($data['satuan']->nama_produk != $data_edit['nama_produk']) {
                $this->form_validation->set_rules('nama_produk', 'Nama Produk', 'trim|required');
            }
            if ($this->form_validation->run() == false) {
                $this->load->view('admin/layout/header', array('title' => 'Edit Produk - ' . $data['satuan']->nama_produk, 'menu' => 'kelola_produk'));
                $this->load->view('admin/master_data/kelola_produk/edit', $data);
            } else {
                if ($this->model_produk->update($id_satuan, $data_edit)) {
                    $this->session->set_flashdata('sukses', 'Berhasil mengubah Data Produk.');
                } else {
                    $this->session->set_flashdata('error', 'Gagal mengubah Data Produk.');
                }
                redirect(site_url('admin/master/kelola_produk'), 'refresh');
            }
        } else {
            $this->load->view('admin/layout/header', array('title' => 'Edit Produk - ' . $data['satuan']->nama_produk, 'menu' => 'kelola_produk'));
            $this->load->view('admin/master_data/kelola_produk/edit', $data);
        }
    }
}
