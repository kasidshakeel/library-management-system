<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class membersController extends CI_Controller {
	public function __construct(){
		parent::__construct();
	 	$this->load->model('membersModel');
    }
	public function index(){

		$getCart['membersData'] = $this->membersModel->getMembers();
		$this->load->view('membersView', $getCart);
	}

	public function members(){
        $this->form_validation->set_rules('Name', 'Name', 'required');
		$this->form_validation->set_rules('Email', 'Email', 'required');
        $this->form_validation->set_rules('Phone', 'Phone', 'required');
        if ($this->form_validation->run()) {
			$postData = $this->input->post();
			$check = $this->membersModel->addMembers($postData);

            if ($check) {
                $this->session->set_flashdata('successMsg', 'Members Added Successfully');
			    redirect('membersController/members');
            }
		}
        else{
            $getMembers['membersData'] = $this->membersModel->getMembers();
		    $this->load->view('membersView', $getMembers);
        }
		
	}

	public function updateMember(){
		$postData = $this->input->post();
		$check = $this->membersModel->update_members($postData);
		if ($check) {
			$this->session->set_flashdata('members_upd_msg','Member Updated Successfully');
			redirect('membersController/members');
		}
		else{
			$this->session->set_flashdata('members_err_msg','Member not Updated');
			redirect('membersController/members');
		}
	}

	public function removeMembers($member_id){
		$check = $this->membersModel->remove_member($member_id);
		if ($check) {
			$this->session->set_flashdata('members_upd_msg','Member Removed Successfully');
			redirect('membersController/members');
		}
		else{
			$this->session->set_flashdata('members_err_msg','Member not Removed');
			redirect('membersController/members');
		}
	}
}
