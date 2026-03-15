<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class membersModel extends CI_Model {


    public function getMembers() {
        return $this->db->get('members')->result();
    }

    public function addMembers($data){
        $data['Membership_date'] = date('Y-m-d');
        $data['Member_ID'] = mt_rand(1111, 9999);
        
        return $this->db->insert('members', $data);
    }

    public function update_members($post){
        $this->db->where('Member_ID', $this->input->post('Member_ID'));
        $this->db->update('members', $post);

        return true;
    }

    public function remove_member($member_id){
        $memberData = $this->db->where('Member_ID', $member_id)->delete('members');
        if ($memberData) {
            return true;
        }
        else {
            return false;
        }
    }

}
