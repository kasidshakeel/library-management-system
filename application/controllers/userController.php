<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class userController extends CI_Controller {
    public function __construct(){
        parent::__construct();
        
        $this->load->model('userModel');
    }

    public function login(){
		$this->form_validation->set_rules('Email', 'E-mail', 'required|trim|valid_email');
    	$this->form_validation->set_rules('Password', 'Password', 'required|trim|min_length[6]');
		if ($this->form_validation->run()) {
			$postData = $this->input->post();
            $query = $this->userModel->loginUser($postData);
            if ($query) {
                if ($this->session->userdata('Member_ID') == 5771) {
                    $this->load->view('index');
                }
                else {
                    $this->load->view('front/home');
                }
            }
            else {
                $this->session->set_flashdata('invalidUser', 'User email or is invalid, Please try again');
                redirect('userController/login');
            }
        }
        else{
            $this->load->view('loginView');
        }
    }

    public function register(){
        $this->form_validation->set_rules('Name', 'User Name', 'required');
        $this->form_validation->set_rules('Phone', 'Phone', 'required|min_length[10]|max_length[10]');
		$this->form_validation->set_rules('Email', 'E-mail', 'required|trim|valid_email|is_unique[members.Email]', ['is_unique'=> 'This email already exists']);
    	$this->form_validation->set_rules('Password', 'Password', 'required|min_length[6]');
		if ($this->form_validation->run()) {
			$postData = $this->input->post();
            $userAdded = $this->userModel->addNewUser($postData);
            if ($userAdded) {
                $this->session->set_flashdata('userAdded', 'User Added Successfully, You can login here');
                redirect('userController/login');
            }
            else {
                $this->session->set_flashdata('userNotAdded', 'User did not added Successfully');
                redirect('userController/register');
            }
        }
        else{
            $this->load->view('registerView');
        }
    }

    public function logout(){
        $this->userModel->logoutUser();
    }
}