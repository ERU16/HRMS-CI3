<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends CI_Controller {

    public function __construct(){
        parent::__construct();
        is_logged_in();
        $this->load->library('form_validation');
    }

    public function index(){
        $this->load->model('Employee_model');

        $data['employees'] = $this->Employee_model->get_all_employees();
        $data['total_employee'] = $this->Employee_model->count_employees();
        $data['present_today'] = $this->Employee_model->count_present_today();

        $data['title'] = "My Profile";
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('user/index', $data);
        $this->load->view('templates/footer', $data);
    }

    public function edit(){
        $data['user'] = $this->db->get_where('users', ['NIM' => $this->session->userdata('NIM')])->row_array();
        $data['title'] = "Edit Profile";

        
        $this->form_validation->set_rules('FirstName', 'First Name', 'required|trim');
        $this->form_validation->set_rules('LastName', 'Last Name', 'required|trim');
        $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email|callback_email_check');

        if($this->form_validation->run() == false){
            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar', $data);
            $this->load->view('templates/topbar', $data);
            $this->load->view('user/edit', $data);
            $this->load->view('templates/footer');
        } else {
            $this->db->set('FirstName', $this->input->post('FirstName'));
            $this->db->set('LastName', $this->input->post('LastName'));
            $this->db->set('email', $this->input->post('email'));
            $this->db->where('NIM', $this->session->userdata('NIM'));
            $this->db->update('users');
            // update email in session as well
            $this->session->set_userdata('email', $this->input->post('email'));
            $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">Your profile has been updated!</div>');
            redirect('user');
        }
    }
        

    public function email_check($email){
        $current_nim = $this->session->userdata('NIM');
        $exists = $this->db->get_where('users', ['email' => $email])->row_array();
        if($exists && $exists['NIM'] != $current_nim){
            $this->form_validation->set_message('email_check', 'This email is already used by another account.');
            return false;
        }
        return true;
    }

}