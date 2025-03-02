<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Kelola_merek extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!$this->session->admin_login) {
            $this->session->set_flashdata('warning', 'Silahkan login untuk melanjutkan.');
            redirect(site_url('login'));
        }
        $this->load->model('model_merek');
    }

    public function index($offset = 0)
    {
        $css = array(
            'assets/plugins/datatables/dataTables.bootstrap.css'
        );
        $js = array(
            'assets/plugins/datatables/dataTables.bootstrap.min.js'
        );

        $data['result'] = $this->model_merek->show();
        $data['curr_page'] = ($offset != '') ? $offset + 1 : 1;
        $data['query'] = '';

        $this->load->view('admin/layout/header', array('title' => 'Kelola merek', 'menu' => 'kelola_merek', 'css' => $css));
        $this->load->view('admin/master_data/kelola_merek/list', $data);
    }

    public function delete($id_merek = 0)
    {
        $referred_from = $this->agent->referrer();
        if ($id_merek == 0) {
            $this->session->set_flashdata('info', 'Merek tidak ditemukan.');
        } else {
            if ($this->model_merek->delete($id_merek)) {
                $this->session->set_flashdata('sukses', 'Berhasil menghapus Data merek.');
            } else {
                $this->session->set_flashdata('error', 'Gagal menghapus Data merek.');
            }
        }
        redirect($referred_from, 'refresh');
    }

    public function tambah()
    {
        if ($this->input->post('submit')) {
            $this->form_validation->set_rules('nama_merek', 'Nama merek', 'trim|required');
            $this->form_validation->set_rules('keterangan', 'Keterangan', 'trim|required');
            if ($this->form_validation->run() == false) {
                $this->load->view('admin/layout/header', array('title' => 'Tambah merek', 'menu' => 'kelola_merek'));
                $this->load->view('admin/master_data/kelola_merek/tambah');
            } else {
                $data['nama_merek'] = $this->input->post('nama_merek');
                $data['keterangan'] = $this->input->post('keterangan');

                if ($this->model_merek->insert($data)) {
                    $this->session->set_flashdata('sukses', 'Berhasil menambah Data merek.');
                } else {
                    $this->session->set_flashdata('error', 'Gagal menambah Data merek.');
                }
                redirect(site_url('admin/master/kelola_merek'), 'refresh');
            }
        } else {
            $this->load->view('admin/layout/header', array('title' => 'Tambah merek', 'menu' => 'kelola_merek'));
            $this->load->view('admin/master_data/kelola_merek/tambah');
        }
    }

    public function edit($id_merek = 0)
    {
        $data['merek'] = $this->model_merek->get($id_merek);
        if (($id_merek == 0) || (!$data['merek'])) {
            $this->session->set_flashdata('info', 'Merek tidak ditemukan.');
            redirect(site_url('admin/master/kelola_merek'), 'refresh');
        }

        $data['id_merek'] = $id_merek;
        if ($this->input->post('submit')) {
            $data_edit['nama_merek'] = $this->input->post('nama_merek');
            $data_edit['keterangan'] = $this->input->post('keterangan');

            // validasi
            if (($data['merek']->nama_merek != $data_edit['nama_merek']) || ($data['merek']->keterangan != $data_edit['keterangan'])) {
                $this->form_validation->set_rules('nama_merek', 'Nama merek', 'trim|required');
                $this->form_validation->set_rules('keterangan', 'Keterangan', 'trim|required');
            }
            if ($this->form_validation->run() == false) {
                $this->load->view('admin/layout/header', array('title' => 'Edit merek - ' . $data['merek']->nama_merek, 'menu' => 'kelola_merek'));
                $this->load->view('admin/master_data/kelola_merek/edit', $data);
            } else {
                if ($this->model_merek->update($id_merek, $data_edit)) {
                    $this->session->set_flashdata('sukses', 'Berhasil mengubah Data merek.');
                } else {
                    $this->session->set_flashdata('error', 'Gagal mengubah Data merek.');
                }
                redirect(site_url('admin/master/kelola_merek'), 'refresh');
            }
        } else {
            $this->load->view('admin/layout/header', array('title' => 'Edit merek - ' . $data['merek']->nama_merek, 'menu' => 'kelola_merek'));
            $this->load->view('admin/master_data/kelola_merek/edit', $data);
        }
    }
}
