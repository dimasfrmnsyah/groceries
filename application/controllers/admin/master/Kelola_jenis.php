<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Kelola_jenis extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!$this->session->admin_login) {
            $this->session->set_flashdata('warning', 'Silahkan login untuk melanjutkan.');
            redirect(site_url('login'));
        }
        $this->load->model('model_jenis');
    }

    public function index($offset = 0)
    {
        $css = array(
            'assets/plugins/datatables/dataTables.bootstrap.css'
        );
        $js = array(
            'assets/plugins/datatables/dataTables.bootstrap.min.js'
        );

        $data['result'] = $this->model_jenis->show();
        $data['curr_page'] = ($offset != '') ? $offset + 1 : 1;
        $data['query'] = '';

        $this->load->view('admin/layout/header', array('title' => 'Kelola jenis', 'menu' => 'kelola_jenis', 'css' => $css));
        $this->load->view('admin/master_data/kelola_jenis/list', $data);
    }

    public function delete($id_jenis = 0)
    {
        $referred_from = $this->agent->referrer();
        if ($id_jenis == 0) {
            $this->session->set_flashdata('info', 'Jenis tidak ditemukan.');
        } else {
            if ($this->model_jenis->delete($id_jenis)) {
                $this->session->set_flashdata('sukses', 'Berhasil menghapus Data jenis.');
            } else {
                $this->session->set_flashdata('error', 'Gagal menghapus Data jenis.');
            }
        }
        redirect($referred_from, 'refresh');
    }

    public function tambah()
    {
        if ($this->input->post('submit')) {
            $this->form_validation->set_rules('nama_jenis', 'Nama jenis', 'trim|required');
            $this->form_validation->set_rules('keterangan', 'Keterangan', 'trim|required');
            if ($this->form_validation->run() == false) {
                $this->load->view('admin/layout/header', array('title' => 'Tambah jenis', 'menu' => 'kelola_jenis'));
                $this->load->view('admin/master_data/kelola_jenis/tambah');
            } else {
                $data['nama_jenis'] = $this->input->post('nama_jenis');
                $data['keterangan'] = $this->input->post('keterangan');

                if ($this->model_jenis->insert($data)) {
                    $this->session->set_flashdata('sukses', 'Berhasil menambah Data jenis.');
                } else {
                    $this->session->set_flashdata('error', 'Gagal menambah Data jenis.');
                }
                redirect(site_url('admin/master/kelola_jenis'), 'refresh');
            }
        } else {
            $this->load->view('admin/layout/header', array('title' => 'Tambah jenis', 'menu' => 'kelola_jenis'));
            $this->load->view('admin/master_data/kelola_jenis/tambah');
        }
    }

    public function edit($id_jenis = 0)
    {
        $data['jenis'] = $this->model_jenis->get($id_jenis);
        if (($id_jenis == 0) || (!$data['jenis'])) {
            $this->session->set_flashdata('info', 'Jenis tidak ditemukan.');
            redirect(site_url('admin/master/kelola_jenis'), 'refresh');
        }

        $data['id_jenis'] = $id_jenis;
        if ($this->input->post('submit')) {
            $data_edit['nama_jenis'] = $this->input->post('nama_jenis');
            $data_edit['keterangan'] = $this->input->post('keterangan');

            // validasi
            if (($data['jenis']->nama_jenis != $data_edit['nama_jenis']) || ($data['jenis']->keterangan != $data_edit['keterangan'])) {
                $this->form_validation->set_rules('nama_jenis', 'Nama jenis', 'trim|required');
                $this->form_validation->set_rules('keterangan', 'Keterangan', 'trim|required');
            }
            if ($this->form_validation->run() == false) {
                $this->load->view('admin/layout/header', array('title' => 'Edit jenis - ' . $data['jenis']->nama_jenis, 'menu' => 'kelola_jenis'));
                $this->load->view('admin/master_data/kelola_jenis/edit', $data);
            } else {
                if ($this->model_jenis->update($id_jenis, $data_edit)) {
                    $this->session->set_flashdata('sukses', 'Berhasil mengubah Data jenis.');
                } else {
                    $this->session->set_flashdata('error', 'Gagal mengubah Data jenis.');
                }
                redirect(site_url('admin/master/kelola_jenis'), 'refresh');
            }
        } else {
            $this->load->view('admin/layout/header', array('title' => 'Edit jenis - ' . $data['jenis']->nama_jenis, 'menu' => 'kelola_jenis'));
            $this->load->view('admin/master_data/kelola_jenis/edit', $data);
        }
    }
}
