<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class issuedController extends CI_Controller {
	public function __construct(){
		parent::__construct();
        $this->load->model('issuedModel');
	}
    
    public function issued(){
		$getIssued['issuedData'] = $this->issuedModel->getissued();
		$this->load->view('issuedView', $getIssued);
    
	}

    public function returnBook($issue_id){
		$check = $this->membersModel->return_book($issue_id);
		if ($check) {
			$this->session->set_flashdata('issued_upd_msg','Issued Removed Successfully');
			redirect('issuedController/issued');
		}
		else{
			$this->session->set_flashdata('issued_err_msg','Issued not Removed');
			redirect('issuedController/issued');
		}
	}
}
