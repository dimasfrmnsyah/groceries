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
        $this->load->library('upload');
    }

    public function index($offset = 0)
    {
        $css = ['assets/plugins/datatables/dataTables.bootstrap.css'];
        $js = ['assets/plugins/datatables/dataTables.bootstrap.min.js'];

        $data['result'] = $this->model_produk->show();
        $data['curr_page'] = ($offset != '') ? $offset + 1 : 1;
        $data['query'] = '';

        $this->load->view('admin/layout/header', ['title' => 'Kelola Produk', 'menu' => 'kelola_produk', 'css' => $css]);
        $this->load->view('admin/master_data/kelola_produk/list', $data);
    }

    public function upload_excel()
    {
        // Konfigurasi upload file
        $config['upload_path'] = './uploads/';
        $config['allowed_types'] = 'xls|xlsx';
        $config['max_size'] = 2048;
        $this->upload->initialize($config);
    
        if (!$this->upload->do_upload('file_excel')) {
            $this->session->set_flashdata('error', $this->upload->display_errors());
            redirect('admin/master/kelola_produk');
        } else {
            $file = $this->upload->data('full_path');
            require 'vendor/autoload.php';
            $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file);
            $sheet = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);
    
            unlink($file); // Hapus file setelah diproses
    
            $data_produk = [];
            foreach ($sheet as $index => $row) {
                if ($index == 1) continue; // Lewati baris header
    
                $kode = trim($row['A']);
                $nama_produk = trim($row['B']);
                $jenis = trim($row['C']);
                $merek = trim($row['D']);
                $satuan = trim($row['E']);
                $keterangan = trim($row['H']);
    
                // Ambil ID & nama dari database (atau buat baru jika tidak ada)
                $jenis_id = $this->model_produk->get_or_create_jenis($jenis);
                $merek_id = $this->model_produk->get_or_create_merek($merek);
                $satuan_id = $this->model_produk->get_or_create_satuan($satuan);
    
                $data_produk[] = [
                    'kode' => $kode,
                    'nama_produk' => $nama_produk,
                    'jenis_id' => $jenis_id,
                    'nama_jenis' => $jenis, // Simpan nama jenis untuk ditampilkan
                    'merek_id' => $merek_id,
                    'nama_merek' => $merek, // Simpan nama merek
                    'satuan_id' => $satuan_id,
                    'nama_satuan' => $satuan, // Simpan nama satuan
                    'keterangan' => $keterangan
                ];
            }
    
            $this->session->set_userdata('preview_produk', $data_produk);
            redirect('admin/master/kelola_produk/preview');
        }
    }
    

    public function preview()
    {
        $data['produk'] = $this->session->userdata('preview_produk');
        if (!$data['produk']) {
            redirect('admin/master/kelola_produk');
        }

        $this->load->view('admin/layout/header', ['title' => 'Preview Produk', 'menu' => 'kelola_produk']);
        $this->load->view('admin/master_data/kelola_produk/preview', $data);
    }

    public function simpan_produk()
    {
        $produk = $this->session->userdata('preview_produk');
        if (!$produk) {
            redirect('admin/master/kelola_produk');
        }
    
        $data_batch = [];
        foreach ($produk as $row) {
            $data_batch[] = [
                'kode' => $row['kode'],
                'nama_produk' => $row['nama_produk'],
                'jenis_id' => $row['jenis_id'],
                'merek_id' => $row['merek_id'],
                'satuan_id' => $row['satuan_id'],
                'keterangan' => $row['keterangan']
            ];
        }
    
        if (!empty($data_batch)) {
            $this->model_produk->insert_batch($data_batch);
        }
    
        $this->session->unset_userdata('preview_produk');
        $this->session->set_flashdata('sukses', 'Data produk berhasil disimpan.');
        redirect('admin/master/kelola_produk');
    }
}    
