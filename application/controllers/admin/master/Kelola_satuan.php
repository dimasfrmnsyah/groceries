<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Kelola_satuan extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!$this->session->admin_login) {
            $this->session->set_flashdata('warning', 'Silahkan login untuk melanjutkan.');
            redirect(site_url('login'));
        }
        $this->load->model('model_satuan');
    }

    public function index($offset = 0)
    {
        $css = array(
            'assets/plugins/datatables/dataTables.bootstrap.css'
        );
        $js = array(
            'assets/plugins/datatables/dataTables.bootstrap.min.js'
        );

        $data['result'] = $this->model_satuan->show();
        $data['curr_page'] = ($offset != '') ? $offset + 1 : 1;
        $data['query'] = '';

        $this->load->view('admin/layout/header', array('title' => 'Kelola Satuan', 'menu' => 'kelola_satuan', 'css' => $css));
        $this->load->view('admin/master_data/kelola_satuan/list', $data);
        $this->load->view('admin/layout/footer', array('js' => $js));
    }

    public function delete($id_satuan = 0)
    {
        $referred_from = $this->agent->referrer();
        if ($id_satuan == 0) {
            $this->session->set_flashdata('info', 'Satuan tidak ditemukan.');
        } else {
            if ($this->model_satuan->delete($id_satuan)) {
                $this->session->set_flashdata('sukses', 'Berhasil menghapus Data Satuan.');
            } else {
                $this->session->set_flashdata('error', 'Gagal menghapus Data Satuan.');
            }
        }
        redirect($referred_from, 'refresh');
    }

    public function tambah()
    {
        if ($this->input->post('submit')) {
            $this->form_validation->set_rules('nama_satuan', 'Nama satuan', 'trim|required');
            $this->form_validation->set_rules('keterangan', 'Keterangan', 'trim|required');
            if ($this->form_validation->run() == false) {
                $this->load->view('admin/layout/header', array('title' => 'Tambah Satuan', 'menu' => 'kelola_satuan'));
                $this->load->view('admin/master_data/kelola_satuan/tambah');
                $this->load->view('admin/layout/footer');
            } else {
                $data['nama_satuan'] = $this->input->post('nama_satuan');
                $data['keterangan'] = $this->input->post('keterangan');

                if ($this->model_satuan->insert($data)) {
                    $this->session->set_flashdata('sukses', 'Berhasil menambah Data Satuan.');
                } else {
                    $this->session->set_flashdata('error', 'Gagal menambah Data Satuan.');
                }
                redirect(site_url('admin/master/kelola_satuan'), 'refresh');
            }
        } else {
            $this->load->view('admin/layout/header', array('title' => 'Tambah Satuan', 'menu' => 'kelola_satuan'));
            $this->load->view('admin/master_data/kelola_satuan/tambah');
            $this->load->view('admin/layout/footer');
        }
    }

    public function edit($id_satuan = 0)
    {
        $data['satuan'] = $this->model_satuan->get($id_satuan);
        if (($id_satuan == 0) || (!$data['satuan'])) {
            $this->session->set_flashdata('info', 'Satuan tidak ditemukan.');
            redirect(site_url('admin/master/kelola_satuan'), 'refresh');
        }

        $data['id_satuan'] = $id_satuan;
        if ($this->input->post('submit')) {
            $data_edit['nama_satuan'] = $this->input->post('nama_satuan');
            $data_edit['keterangan'] = $this->input->post('keterangan');

            // validasi
            if (($data['satuan']->nama_satuan != $data_edit['nama_satuan']) || ($data['satuan']->keterangan != $data_edit['keterangan'])) {
                $this->form_validation->set_rules('nama_satuan', 'Nama satuan', 'trim|required');
                $this->form_validation->set_rules('keterangan', 'Keterangan', 'trim|required');
            }
            if ($this->form_validation->run() == false) {
                $this->load->view('admin/layout/header', array('title' => 'Edit Satuan - ' . $data['satuan']->nama_satuan, 'menu' => 'kelola_satuan'));
                $this->load->view('admin/master_data/kelola_satuan/edit', $data);
                $this->load->view('admin/layout/footer');
            } else {
                if ($this->model_satuan->update($id_satuan, $data_edit)) {
                    $this->session->set_flashdata('sukses', 'Berhasil mengubah Data Satuan.');
                } else {
                    $this->session->set_flashdata('error', 'Gagal mengubah Data Satuan.');
                }
                redirect(site_url('admin/master/kelola_satuan'), 'refresh');
            }
        } else {
            $this->load->view('admin/layout/header', array('title' => 'Edit Satuan - ' . $data['satuan']->nama_satuan, 'menu' => 'kelola_satuan'));
            $this->load->view('admin/master_data/kelola_satuan/edit', $data);
            $this->load->view('admin/layout/footer');
        }
    }
}
