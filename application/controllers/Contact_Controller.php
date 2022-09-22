<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Contact_Controller extends CI_Controller {

	public function __construct()
    {
            parent::__construct();
            // Your own constructor code
            $this->load->model('Model_Contact');
    }

    public function index()
	{
		redirect('Contact_Controller/loadRecord');
	}

	public function proses_tambahContact(){

			$result=$this->Model_Contact->addNewContact();

			if($result){

				// jika berjaya tambah pada model
				$this->session->set_flashdata('item',1);
			}else{
				// jika tidak berjaya ditambah pada model
				$this->session->set_flashdata('item',2);
			}
		}

	//Add new contact - Without using jquery
	// public function proses_tambahContact(){

	// 		$result=$this->Model_Contact->addNewContact();

	// 		if($result){

	// 			// jika berjaya tambah pada model
	// 			$this->session->set_flashdata('item',1);
	// 			redirect('Contact_Controller/loadRecord');
	// 		}else{
	// 			// jika tidak berjaya ditambah pada model
	// 			$this->session->set_flashdata('item',2);
	// 			redirect('Contact_Controller/loadRecord');
	// 		}
	// 	}

	//Add new contact - Using jquery

	//Find contact detail to display into editModal
	public function findContact(){	

		$id=$this->input->get('id_contact');
		$get_contactDetail=$this->Model_Contact->getContactDetail($id);


	
		echo json_encode($get_contactDetail);
	
	
		}

	//Update contact information
	public function updateContact(){

		$userID=$this->input->post('contactID');
	
			$result=$this->Model_Contact->updateContact($userID);

			if($result){

				// jika berjaya tambah pada model
				$this->session->set_flashdata('item',3);
				redirect('Contact_Controller/loadRecord');
			}else{
				// jika tidak berjaya ditambah pada model
				$this->session->set_flashdata('item',4);
				redirect('Contact_Controller/loadRecord');
			}		

	}

	//Delete contact from database
	public function deleteContact(){

			$contact_id=$this->input->post('contact_id');

			$result=$this->Model_Contact->deleteContact($contact_id);

			if($result){

				$this->session->set_flashdata('item',5);
				redirect('Contact_Controller/loadRecord');
			}else{
				$this->session->set_flashdata('item',6);
				redirect('Contact_Controller/loadRecord');
			}
		}

	//Get record detail and display into contact table list with pagination
	public function loadRecord($rowno=0){

		// Search text
		$search_text = "";
		if($this->input->post('submit') != NULL ){
			$search_text = $this->input->post('search');
			$this->session->set_userdata(array("search"=>$search_text));
		}else{
			if($this->session->userdata('search') != NULL){
				$search_text = $this->session->userdata('search');
			}
		}

		// Row per page
		$rowperpage = 10;

		// Row position
		if($rowno != 0){
			$rowno = ($rowno-1) * $rowperpage;
		}
      	
      	// All records count
      	$allcount = $this->Model_Contact->getrecordCount($search_text);

      	// Get  records
      	//contactLists
      	$users_record = $this->Model_Contact->getData($rowno,$rowperpage,$search_text);
      	
      	// Pagination Configuration
      	$config['base_url'] = base_url().'Contact_Controller/loadRecord';
      	$config['use_page_numbers'] = TRUE;
		$config['total_rows'] = $allcount;
		$config['per_page'] = $rowperpage;

		//pagination styling
		$config['full_tag_open'] = "<ul class='pagination'>";
	    $config['full_tag_close'] = '</ul>';
	    $config['num_tag_open'] = '<li>';
	    $config['num_tag_close'] = '</li>';
	    $config['cur_tag_open'] = '<li class="active" style="background-color: #518acb"><a href="#" style="color: #fff">';
	    $config['cur_tag_close'] = '</a></li>';
	    $config['prev_tag_open'] = '<li>';
	    $config['prev_tag_close'] = '</li>';
	    $config['first_tag_open'] = '<li>';
	    $config['first_tag_close'] = '</li>';
	    $config['last_tag_open'] = '<li>';
	    $config['last_tag_close'] = '</li>';

	    $config['prev_link'] = '<i class="fas fa-long-arrow-left"></i>Previous';
	    $config['prev_tag_open'] = '<li>';
	    $config['prev_tag_close'] = '</li>';


	    $config['next_link'] = 'Next<i class="fas fa-long-arrow-right"></i>';
	    $config['next_tag_open'] = '<li>';
	    $config['next_tag_close'] = '</li>';

		// Initialize
		$this->pagination->initialize($config);

		$data['pagination'] = $this->pagination->create_links();
		$data['result'] = $users_record;
		$data['row'] = $rowno;
		$data['search'] = $search_text;

		// Load view
		$this->load->view('main',$data);
		
	}

}