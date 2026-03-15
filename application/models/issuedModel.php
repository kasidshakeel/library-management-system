<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class issuedModel extends CI_Model {
    public function userId(){
        return $this->session->userdata('Member_ID');
    }

    public function addBook($book){
        
        $data['Issue_ID'] = mt_rand(1111, 9999);
        $data['Member'] = $this->userId();
        $bookData = $bookDetails = $this->db->where('Book_ID', $book['Book_ID'])->get('books')->row_array();
        $data['Book'] = $bookData['Title'];        
		$data['Issue_date'] = date('Y-m-d');
        $data['Status'] = 1;
        
        return $this->db->insert('borrow_records', $data);
	}
    
    public function getMemberIssued() {
        return $this->db->where(['Member' => $this->userId(), 'Status' => 1])->get('borrow_records')->result();
    }

    public function getIssued() {
        return $this->db->get('borrow_records')->result();
    }

    public function return_book($issued_id){
        $data = [
            'Status' => 0,
            'Return_Date' => date('Y-m-d H:i:s')
        ];

        $this->db->where([
            'Issue_ID' => $issued_id,
            'Member' => $this->userId()
        ]);

        $updated = $this->db->update('borrow_records', $data);

        return $updated ? true : false;
    }

}
