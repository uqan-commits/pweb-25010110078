<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('UserModel');
        $this->load->library('form_validation');
    }

    public function index()
    {
        if ($this->session->userdata('user_id')) {
            redirect('kategori');
        }
        $this->load->view('auth/login');
    }

    public function login()
    {
        if ($this->session->userdata('user_id')) {
            redirect('kategori');
        }

        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('auth/login');
        } else {
            $email    = $this->input->post('email');
            $password = $this->input->post('password');

            $user = $this->UserModel->get_by_email($email);

            if ($user && password_verify($password, $user->user_password)) {
                $this->session->sess_regenerate(TRUE);
                $this->session->set_userdata(array(
                    'user_id'   => $user->user_id,
                    'user_name' => $user->user_name,
                ));
                redirect('kategori');
            } else {
                $this->session->set_flashdata('error', 'Email atau password salah.');
                redirect('auth');
            }
        }
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('auth');
    }
}