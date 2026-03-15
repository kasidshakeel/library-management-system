<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class homeController extends CI_Controller {
	public function __construct(){
		parent::__construct();
        $this->load->model('booksModel');
		$this->load->model('issuedModel');
	}

	public function index(){
		$this->load->view('front/home');
	}
	
	public function books(){
        
        $getBook['booksData'] = $this->booksModel->getBooks();
		$this->load->view('front/books', $getBook);
    
	}

	public function bookDetails($book_id){
        
        $getBook['bookData'] = $this->booksModel->getBook($book_id);
		$this->load->view('front/bookDetails', $getBook);
    
	}

	public function issued(){
        
        $getData['issuedBook'] = $this->issuedModel->getMemberIssued();
		$this->load->view('front/issued', $getData);
    
	}

	public function issueBook(){
		$book = $this->input->post();
		$check = $this->issuedModel->addBook($book);
		if ($check) {
			$getData['issuedBook'] = $this->issuedModel->getMemberIssued();
			$this->load->view('front/issued', $getData);
		}
	}

	public function returnBook($issue_id){
		$check = $this->issuedModel->return_book($issue_id);
		if ($check) {
			$this->session->set_flashdata('issued_upd_msg','Issued Removed Successfully');
			redirect('homeController/issued');
		}
		else{
			$this->session->set_flashdata('issued_err_msg','Issued not Removed');
			redirect('homeController/issued');
		}
	}
}
