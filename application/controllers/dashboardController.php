<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class dashboardController extends CI_Controller {
	public function __construct(){
		parent::__construct();
        $this->load->model('booksModel');
	}

	public function index(){
		$this->load->view('index');
	}

	public function getbooks(){
        
        $getCart['booksData'] = $this->booksModel->getBooks();
	    $this->load->view('booksView', $getCart);		
	}
	
}
