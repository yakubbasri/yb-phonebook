<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Model_Contact extends CI_Model {

	//Add Contact using jquery
	public function addNewContact(){

		$data=array(

			'name'=>$this->input->post('name'),
			'phonetype'=>implode(', ', $this->input->post('type')),
			'phoneNum'=>implode(', ', $this->input->post('phone'))
		);

		
		$this->db->insert('userInfo',$data); 

		if($this->db->affected_rows() > 0){

			return true;
		}else{

			return false;
		}
	}

	//Add contact without using jquery
	// public function addNewContact(){

	// 	$typeL = implode(', ', $this->input->post('type'));
	// 	$phoneP = implode(', ', $this->input->post('phone'));

	// 	$data=array(

	// 		'name'=>$this->input->post('nama'),
	// 		'phonetype'=>$typeL,
	// 		'phoneNum'=>$phoneP
	// 	);

		
	// 	$this->db->insert('userInfo',$data); 

	// 	if($this->db->affected_rows() > 0){

	// 		return true;
	// 	}else{

	// 		return false;
	// 	}
	// }

	public function getContactDetails(){

		$row=$this->db->query('select * from userInfo');
		return $row;
	}

	public function getContactDetail($id){

		$this->db->where('userInfo.id',$id);
		$query=$this->db->get('userInfo');

		if($query->num_rows()>0){

			return $query->row();
		}else{

			return false;
		}
	}

	public function updateContact($userID){

		$typeL = implode(', ', $this->input->post('type'));
		$phoneP = implode(', ', $this->input->post('phone'));

		$data=array(

			'name'=>$this->input->post('nama'),
			'phoneType'=>$typeL,
			'phoneNum'=>$phoneP,
		);

		$this->db->where('id',$userID);
		$this->db->update('userInfo',$data);

		if($this->db->affected_rows()>0){

			return true;
		}else{

			return false;
		}

	}

	public function deleteContact($contact_id){

		$this->db->where('id',$contact_id);
		$this->db->delete('userInfo');

		if($this->db->affected_rows()>0){
			return true;
		}else{

			return false;
		}
	}

    // Select total records
    public function getrecordCount($search = '') {

    	$this->db->select('count(*) as allcount');
      	$this->db->from('userInfo');
      
      	if($search != ''){
       		$this->db->like('name', $search);
			$this->db->or_like('phoneNum', $search);
      	}

      	$query = $this->db->get();
      	$result = $query->result_array();
      
      	return $result[0]['allcount'];
    }

    //Get details for all contact information
    public function getData($rowno,$rowperpage,$search="") {
			
		$this->db->select('*');
		$this->db->from('userInfo');
		$this->db->order_by('name');

		if($search != ''){
        	$this->db->like('name', $search);
			$this->db->or_like('phoneNum', $search);
        }

        $this->db->limit($rowperpage, $rowno);  
		$query = $this->db->get();
       	
		return $query->result();
	}

}