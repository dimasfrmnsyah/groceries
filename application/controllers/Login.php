<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Login extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('model_user');
        if ($this->agent->is_robot()) {
            $this->output->set_status_header('404');
        }
    }

    public function index(): void
    {
        $this->load->view('admin/login/login');
    }

    public function check(): void
    {
        $username = $this->input->post('username');
        $password = $this->input->post('password');

        $result = $this->model_user->getLogin($username);
        if ($result) {
            $result = $result[0];

            if (password_verify($password, $result->password)) {
                $session_data = array(
                    'id_user' => $result->id_user,
                    'nama' => $result->nama,
                    'admin_login' => true,
                    'admin' => $result->hak_akses === 'admin' ? true : false,
                );
                $this->session->set_userdata($session_data);
                redirect(site_url('admin/dashboard'));
            } else {
                $this->session->set_flashdata('warning', 'Email atau Password salah.');
                redirect('login', 'refresh');
            }
        } else {
            $this->session->set_flashdata('warning', 'Pengguna tidak ditemukan.');
            redirect(site_url('login'), 'refresh');
        }
    }

    public function destroy(): void
    {
        $this->session->sess_destroy();
        redirect(site_url('login'));
    }
}