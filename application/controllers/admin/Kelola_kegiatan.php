<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kelola_kegiatan extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if(!$this->session->admin_login) {
            $this->session->set_flashdata('warning', 'Silahkan login untuk melanjutkan.');
            redirect(site_url('login'));
        }
        $this->load->model('model_kegiatan');
    }

    public function index($offset = 0) {
        $css = array(
            'assets/plugins/datatables/dataTables.bootstrap.css'
            );
        $data['js'] = array(
            'assets/plugins/datatables/jquery.dataTables.min.js',
            'assets/plugins/datatables/dataTables.bootstrap.min.js' 
            );
 
        $data['result'] = $this->model_kegiatan->show();
        $data['curr_page'] = ($offset != '') ? $offset + 1: 1;
        $data['query'] = '';

        $this->load->view('admin/layout/header', array('title' => 'Kelola Kegiatan', 'menu' => 'kelola_kegiatan', 'css' => $css));
        $this->load->view('admin/kelola_kegiatan/list', $data);
    }

    public function delete($id_kegiatan = 0) {
        $referred_from = $this->agent->referrer();
        if($id_kegiatan == 0) {
            $this->session->set_flashdata('info', 'Kegiatan tidak ditemukan.');
        } else { 
            if($this->model_kegiatan->delete($id_kegiatan)) {
                $this->session->set_flashdata('sukses', 'Berhasil menghapus Data Kegiatan.');
            } else {
                $this->session->set_flashdata('error', 'Gagal menghapus Data Kegiatan.');
            } 
        }
        redirect($referred_from, 'refresh');
    }
 
    public function tambah() {
        if($this->input->post('submit')) { 
            
            // validasi 
            $this->form_validation->set_rules('tanggal', 'Tanggal', 'trim|required'); 
            $this->form_validation->set_rules('jam_mulai', 'Jam Mulai', 'trim|required'); 
            $this->form_validation->set_rules('jam_selesai', 'Jam Selesai', 'trim|required'); 
            $this->form_validation->set_rules('uraian_kegiatan', 'Uraian Kegiatan', 'trim|required'); 
            $this->form_validation->set_rules('tempat_kegiatan', 'Tempat Kegiatan', 'trim|required'); 
            $this->form_validation->set_rules('alamat', 'Alamat', 'trim|required'); 
            $this->form_validation->set_rules('pelaksana', 'Pelaksana', 'trim|required'); 
            $this->form_validation->set_rules('keterangan', 'Keterangan', 'trim|required'); 

            if ($this->form_validation->run() == false) {
                $this->load->view('admin/layout/header', array('title' => 'Tambah Kegiatan', 'menu' => 'kelola_kegiatan'));
                $this->load->view('admin/kelola_kegiatan/tambah');
            } else {

                $data['tanggal'] = $this->input->post('tanggal'); 
                $data['jam_mulai'] = $this->input->post('jam_mulai'); 
                $data['jam_selesai'] = $this->input->post('jam_selesai'); 
                $data['uraian_kegiatan'] = $this->input->post('uraian_kegiatan'); 
                $data['tempat_kegiatan'] = $this->input->post('tempat_kegiatan'); 
                $data['alamat'] = $this->input->post('alamat'); 
                $data['pelaksana'] = $this->input->post('pelaksana'); 
                $data['keterangan'] = $this->input->post('keterangan'); 

                if($this->model_kegiatan->insert($data)) {
                    $this->session->set_flashdata('sukses', 'Berhasil menambah Data Kegiatan.');
                } else {
                    $this->session->set_flashdata('error', 'Gagal menambah Data Kegiatan.');
                }
                redirect(site_url('admin/kelola_kegiatan'), 'refresh');
            }
        } else {
            $this->load->view('admin/layout/header', array('title' => 'Tambah Kegiatan', 'menu' => 'kelola_kegiatan'));
            $this->load->view('admin/kelola_kegiatan/tambah'); 
        }
    }

    public function edit($id_kegiatan = 0) {
        $data['kegiatan'] = $this->model_kegiatan->get($id_kegiatan); 
        if(($id_kegiatan == 0) || (!$data['kegiatan'])) {
            $this->session->set_flashdata('info', 'Kegiatan tidak ditemukan.');
            redirect(site_url('admin/kelola_kegiatan'), 'refresh');
        } 
        $data['id_kegiatan'] = $id_kegiatan;
        if($this->input->post('submit')) {

                $data_edit['tanggal'] = $this->input->post('tanggal'); 
                $data_edit['jam_mulai'] = $this->input->post('jam_mulai'); 
                $data_edit['jam_selesai'] = $this->input->post('jam_selesai'); 
                $data_edit['uraian_kegiatan'] = $this->input->post('uraian_kegiatan'); 
                $data_edit['tempat_kegiatan'] = $this->input->post('tempat_kegiatan'); 
                $data_edit['alamat'] = $this->input->post('alamat'); 
                $data_edit['pelaksana'] = $this->input->post('pelaksana'); 
                $data_edit['keterangan'] = $this->input->post('keterangan'); 

            // validasi  
            if($data['kegiatan']->tanggal != $data_edit['tanggal']) {
            $this->form_validation->set_rules('tanggal', 'Tanggal', 'trim|required'); 
            }  
            if($data['kegiatan']->jam_mulai != $data_edit['jam_mulai']) {
            $this->form_validation->set_rules('jam_mulai', 'Jam Mulai', 'trim|required'); 
            }  
            if($data['kegiatan']->jam_selesai != $data_edit['jam_selesai']) {
            $this->form_validation->set_rules('jam_selesai', 'Jam Selesai', 'trim|required'); 
            }   
            if($data['kegiatan']->uraian_kegiatan != $data_edit['uraian_kegiatan']) {
            $this->form_validation->set_rules('uraian_kegiatan', 'Uraian Kegiatan', 'trim|required'); 
            }  
            if($data['kegiatan']->tempat_kegiatan != $data_edit['tempat_kegiatan']) {
            $this->form_validation->set_rules('tempat_kegiatan', 'Tempat Kegiatan', 'trim|required'); 
            }  
            if($data['kegiatan']->alamat != $data_edit['alamat']) {
            $this->form_validation->set_rules('alamat', 'Alamat', 'trim|required'); 
            }  
            if($data['kegiatan']->pelaksana != $data_edit['pelaksana']) {
            $this->form_validation->set_rules('pelaksana', 'Pelaksana', 'trim|required'); 
            }  
            if($data['kegiatan']->keterangan != $data_edit['keterangan']) {
            $this->form_validation->set_rules('keterangan', 'Keterangan', 'trim|required'); 
            }                       
            if ($this->form_validation->run() == false) {
                $this->load->view('admin/layout/header', array('title' => 'Edit Kegiatan - ' . $data['kegiatan']->tanggal, 'menu' => 'kelola_kegiatan'));
                $this->load->view('admin/kelola_kegiatan/edit', $data);
            } else {

                if($this->model_kegiatan->update($data_edit, $id_kegiatan)) {
                    $this->session->set_flashdata('sukses', 'Berhasil mengubah Data Kegiatan.');
                } else {
                    $this->session->set_flashdata('error', 'Gagal mengubah Data Kegiatan.');
                }
                redirect(site_url('admin/kelola_kegiatan'), 'refresh');
            }
        } else {
            $this->load->view('admin/layout/header', array('title' => 'Edit Kegiatan - ' . $data['kegiatan']->tanggal, 'menu' => 'kelola_kegiatan'));
            $this->load->view('admin/kelola_kegiatan/edit', $data); 
        }
    }  
}
