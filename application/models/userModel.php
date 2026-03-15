<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class userModel extends CI_Model{
    public function addNewUser($postData){
        $postData['Member_ID'] = mt_rand(1111, 9999);
        $postData['Membership_date'] = date('Y-m-d');
        $postData['Password'] = password_hash($postData['Password'], PASSWORD_BCRYPT);

        if($this->db->insert('members', $postData)){
            return true;
        }
        else{
            return false;
        }
        
    }

    public function loginUser($postData){
        
        $query = $this->db->where('Email', $postData['Email'])->get('members')->row();;
        if ($query) {
            // pending work here 
            $this->session->set_userdata('Member_ID', $query->Member_ID);
            $this->session->set_userdata('Name', $query->Name);
            if (password_verify($postData['Password'], $query->Password)) {
                return true;
            }
            else {
                return false;
            }
            
        }
        else{
            return false;
        }
    }

    public function logoutUser()
    {
        $this->session->unset_userdata(['Member_ID', 'Name']);
        $this->session->sess_destroy();
        redirect('homeController');
    }
}
?>