<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct(){
        parent::__construct();
        $this->load->library('form_validation');

    }

    public function index(){
        $this->form_validation->set_rules('identity', 'Email/NIM', 'required|trim');
        $this->form_validation->set_rules('password', 'Password', 'required|trim');

        if($this->form_validation->run() == false){
            $title['title'] = "Login Page";
            $this->load->view('templates/auth_header', $title);
            $this->load->view('auth/login');
            $this->load->view('templates/auth_footer');  
        }else{
            //validasi sukses
            $this-> _login();
        }
    }

    private function _login(){
        $cek = $this->input->post('identity');
        $password = $this->input->post('password');
        $user = $this->db->get_where('users', ['email' => $cek])->row_array();
        if(!$user){
            $user = $this->db->get_where('users', ['NIM' => $cek])->row_array();
        }
        //usernya ada
        if($user){
            if($user['is_actived'] == 0){
                $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">This email/NIM has not been activated!</div>');
                redirect('auth');
            }else{
                //cek password
            if(password_verify($password, $user['password'])){
                //benar
                    $data = [
                    'NIM' => $user['NIM'],
                    'email' => $user['email'],
                    'role_id' => $user['role_id']
                    ];
                    $this->session->set_userdata($data);
                    if($user['role_id'] == 1){
                        
                        redirect('admin');
                    }else{
                        
                        redirect('user');
                    }
                    
                }else{
                    //salah
                    $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">Wrong password!</div>');
                    redirect('auth');
            }
            }
            
        }else{
            //usernya gaada
            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">Email/NIM is not registered!</div>');
            redirect('auth');
        }
    }

    public function register(){
        
        $this->form_validation->set_rules('FirstName', 'First Name', 'required|trim');
        $this->form_validation->set_rules('LastName', 'Last Name', 'required|trim');
        $this->form_validation->set_rules('email', 'email', 'required|trim|valid_email|is_unique[users.email]', [
            'is_unique' => 'This email has already registered!'
        ]);
        $this->form_validation->set_rules('NIM', 'NIM', 'required|trim|numeric|min_length[9]|max_length[9]', [
            'min_length' => 'NIM must be 9 digits!',
            'max_length' => 'NIM must be 9 digits!'
        ]);
        $this->form_validation->set_rules('password', 'Password', 'required|trim|min_length[6]|matches[RepeatPassword]', [
            'matches' => 'Password does not match!',
            'min_length' => 'Password too short!.'
        ]);
        $this->form_validation->set_rules('RepeatPassword', 'Password Confirmation', 'required|trim|matches[password]', [
            'matches' => 'Password does not match!'
        ]);
        if($this->form_validation->run() == false){
            $data['title'] = "Register Account";
            $this->load->view('templates/auth_header', $data);
            $this->load->view('auth/register');
            $this->load->view('templates/auth_footer');  
        }else{
            //validasi sukses
            $data = [
                'FirstName' => $this->input->post('FirstName', true),
                'LastName' => $this->input->post('LastName', true),
                'email' => $this->input->post('email', true),
                'NIM' => $this->input->post('NIM', true),
                'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
                'role_id' => 2,
                'is_actived' => 1,
                'date_created' => time()
            ];
            $this->db->insert('users', $data);
            $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">Congratulations! Your account has been created. Please login.</div>');
            redirect('auth');
        }
    }
    public function logout(){
        $this->session->unset_userdata('NIM');
        $this->session->unset_userdata('role_id');

        $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">You have been logged out!</div>');
        redirect('auth');
    }
}
