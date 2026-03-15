<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class booksController extends CI_Controller {
	public function __construct(){
		parent::__construct();
	 	$this->load->model('booksModel');
    }
	public function index(){
		$getCart['booksData'] = $this->booksModel->getCart();
		$this->load->view('booksView', $getCart);
	}
    
	public function books(){
        $this->form_validation->set_rules('Title', 'Title', 'required');
		$this->form_validation->set_rules('Author', 'Author', 'required');
        $this->form_validation->set_rules('Publisher', 'Publisher', 'required');
        $this->form_validation->set_rules('Quantity', 'Quantity', 'required|numeric');
        if ($this->form_validation->run()) {
			$postData = $this->input->post();
			$check = $this->booksModel->addBooks($postData);

            if ($check) {
                $this->session->set_flashdata('successMsg', 'Books Added Successfully');
			    redirect('booksController/books');
            }
		}
        else{
            $getBook['booksData'] = $this->booksModel->getBooks();
		    $this->load->view('booksView', $getBook);
        }
		
	}

	public function updateBook(){
		$postData = $this->input->post();
		$check = $this->booksModel->update_books($postData);
		if ($check) {
			$this->session->set_flashdata('books_upd_msg','Book Updated Successfully');
			redirect('booksController/books');
		}
		else{
			$this->session->set_flashdata('books_err_msg','Book not Updated');
			redirect('booksController/books');
		}
	}

	public function removeBooks($book_id){
		$check = $this->booksModel->remove_book($book_id);
		if ($check) {
			$this->session->set_flashdata('books_upd_msg','Book Removed Successfully');
			redirect('booksController/books');
		}
		else{
			$this->session->set_flashdata('books_err_msg','Book not Removed');
			redirect('booksController/books');
		}
	}
}
