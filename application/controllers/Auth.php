<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct(){
        parent::__construct();
        $this->load->library(['form_validation','session']);
        $this->load->model('Auth_model');
    }

    public function index()
    {
        $this->form_validation->set_rules('username', 'username', 'required|trim');
        $this->form_validation->set_rules('password', 'Password', 'required|trim');

        if ($this->form_validation->run() == false) {

            $data['title'] = "Login Page";
            $this->load->view('templates/auth_header', $data);
            $this->load->view('auth/login');
            $this->load->view('templates/auth_footer');

        } else {
            $this->_login();
        }
    }

    private function _login()
    {
        $username = $this->input->post('username', true);
        $password = $this->input->post('password', true);
        $user = $this->Auth_model->login($username);
        
        if (password_verify($password, $user->password)) {

            $session = [
                'user_id'     => $user->id,
                'employee_id' => $user->employee_id,
                'username'    => $user->username,
                'full_name'   => $user->full_name,
                'role'        => $user->role,
                'logged_in'   => true
            ];

            $this->session->set_userdata($session);
            redirect('dashboard');

        } else {
            $this->session->set_flashdata(
                'error',
                '<div class="alert alert-danger">Username atau password salah</div>'
            );
            redirect('auth');
        }
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('auth');
    }
}
