<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class booksModel extends CI_Model {
    public function addBooks($data){
        $data['Book_ID'] = mt_rand(1111, 9999);
        
        return $this->db->insert('books', $data);
    }

    public function getBooks() {
        return $this->db->get('books')->result();
    }

    public function getBook($book_id) {
        return $this->db->where('Book_ID', $book_id)->get('books')->result();
    }

    public function update_books($post){
        $this->db->where('Book_ID', $this->input->post('Book_ID'));
        $this->db->update('books', $post);

        return true;
    }

    public function remove_book($book_id){
        $bookData = $this->db->where('Book_ID', $book_id)->delete('books');
        if ($bookData) {
            return true;
        }
        else {
            return false;
        }
    }

}
