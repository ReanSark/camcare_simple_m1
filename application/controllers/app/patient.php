<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

require APPPATH.'controllers/general.php'; 

class Patient extends General{

	private $limit = 10;

	public function __construct(){
		parent::__construct();
		$this->load->model("app/patient_model");
		$this->load->model("general_model");
		if(General::is_logged_in() == FALSE){
            redirect(base_url().'login');    
        }
		General::variable();	
		
		$this->lang->load("message","english");
		
	}
	
	public function index($offset = 0){
		$this->patient_master($offset);
	}

	public function patient_master($offset = 0){
		// Both listing routes must enforce the original Patient Master permission.
		$this->session->set_userdata('page_name','patient_master');
		$page_id = $this->general_model->getPageID();
		$userRole = $this->general_model->getUserLoggedIn($this->session->userdata('username'));
		if (!$page_id || !$userRole || General::has_rights_to_access($page_id->page_id,$userRole->user_role) == FALSE){
			redirect(base_url().'access_denied');
			return;
		}

		$this->session->set_userdata(array(
			'tab' => 'patient',
			'module' => 'patient_master',
			'subtab' => '',
			'submodule' => ''
		));

		$filterError = '';
		$filters = array();
		$defaults = array('search' => '', 'per_page' => '20', 'sort' => 'latest');
		$isPost = $this->input->method(TRUE) === 'POST';
		foreach ($defaults as $key => $default) {
			$value = $this->input->get($key);
			// Compatibility with the old Patient Master POST search form.
			if ($value === NULL && $isPost) {
				$value = $this->input->post($key);
			}
			if ($value === NULL) {
				$filters[$key] = $default;
			} elseif (!is_string($value)) {
				$filters[$key] = $default;
				$filterError = 'Invalid search filters. Please check your selections.';
			} else {
				$filters[$key] = trim($value);
			}
		}
		if (strlen($filters['search']) > 640 ||
			count(preg_split('/\s+/', $filters['search'], -1, PREG_SPLIT_NO_EMPTY)) > 30) {
			$filterError = 'Please enter a shorter search term.';
		}
		if (!in_array($filters['per_page'], array('10','20','50','100'), TRUE)) {
			$filters['per_page'] = '20';
		}
		if (!in_array($filters['sort'], array('latest','oldest','name'), TRUE)) {
			$filters['sort'] = 'latest';
		}
		$perPage = (int) $filters['per_page'];
		// Retain the legacy session value for other callers, but this page
		// uses only the explicit request filters to avoid stale search state.
		$this->session->set_userdata('search_patient_master', $filters['search']);

		$listUrl = base_url().'app/patient/index';
		$queryString = '?'.http_build_query($filters, '', '&', PHP_QUERY_RFC3986);
		if ($isPost && $filterError === '') {
			redirect($listUrl.$queryString);
			return;
		}

		$uri_segment = 4;
		$rawOffset = (string) $this->uri->segment($uri_segment, '0');
		$offset = ctype_digit($rawOffset) ? (int) $rawOffset : 0;
		$totalRows = 0;
		$patients = array();
		$this->data['pagination'] = '';

		if ($filterError === '') {
			$totalRows = (int) $this->patient_model->count_all($filters['search']);
			$lastOffset = $totalRows > 0 ? (int) floor(($totalRows - 1) / $perPage) * $perPage : 0;
			$offset = (int) floor(min($offset, $lastOffset) / $perPage) * $perPage;
			if ($rawOffset !== (string) $offset) {
				redirect($listUrl.($offset > 0 ? '/'.$offset : '').$queryString);
				return;
			}
			$patients = $this->patient_model->getAll($perPage, $offset, $filters['search'], $filters['sort']);

			$config = array(
				'base_url' => $listUrl.'/',
				'first_url' => $listUrl.$queryString,
				'suffix' => $queryString,
				'reuse_query_string' => FALSE,
				'page_query_string' => FALSE,
				'use_page_numbers' => FALSE,
				'total_rows' => $totalRows,
				'per_page' => $perPage,
				'cur_page' => $offset,
				'uri_segment' => $uri_segment,
				'full_tag_open' => '<ul class="pagination no-margin">',
				'full_tag_close' => '</ul>',
				'first_link' => '&laquo; First',
				'first_tag_open' => '<li class="prev page">',
				'first_tag_close' => '</li>',
				'last_link' => 'Last &raquo;',
				'last_tag_open' => '<li class="next page">',
				'last_tag_close' => '</li>',
				'next_link' => 'Next &rarr;',
				'next_tag_open' => '<li class="next page">',
				'next_tag_close' => '</li>',
				'prev_link' => '&larr; Previous',
				'prev_tag_open' => '<li class="prev page">',
				'prev_tag_close' => '</li>',
				'cur_tag_open' => '<li class="active"><a aria-current="page">',
				'cur_tag_close' => '</a></li>',
				'num_tag_open' => '<li class="page">',
				'num_tag_close' => '</li>'
			);
			$this->pagination->initialize($config);
			$this->data['pagination'] = $this->pagination->create_links();
		}

		$tmpl = array('table_open' => '<table class="table table-hover table-striped">');
		$this->table->set_template($tmpl);
		$this->table->set_empty('&nbsp;');
		$this->table->set_heading('Patient No', 'Patient Name', 'Gender', 'Civil Status', 'Age', 'Date Entry', 'Action');

		foreach ($patients as $patient) {
			$id = (string) $patient->patient_no;
			$entry = (string) $patient->date_entry;
			$time = strtotime($entry);
			$dateEntry = ($entry === '' || substr($entry, 0, 10) === '0000-00-00' || $time === FALSE)
				? '&mdash;' : html_escape(date('M d, Y H:i:s', $time));
			$this->table->add_row(
				anchor('app/patient/view/'.rawurlencode($id), html_escape($id)),
				html_escape((string) $patient->name),
				html_escape((string) $patient->gender),
				html_escape((string) $patient->civil_status),
				html_escape((string) $patient->age),
				$dateEntry,
				anchor('app/patient/edit/'.rawurlencode($id), 'Modify')
			);
		}

		$this->data['filters'] = $filters;
		$this->data['filterError'] = $filterError;
		$this->data['totalRows'] = $totalRows;
		$this->data['firstRow'] = count($patients) > 0 ? $offset + 1 : 0;
		$this->data['lastRow'] = count($patients) > 0 ? $offset + count($patients) : 0;
		$this->data['message'] = $this->session->flashdata('message');
		$this->data['table'] = $this->table->generate();
		$this->load->view('app/patient/index',$this->data);
	}

	public function view($id){
		$this->data['patientInfo'] = $this->patient_model->getPatientInfo($id);
		$this->load->view("app/patient/view",$this->data);
	}
	
	public function addPatient(){
		// user restriction function
		$this->session->set_userdata('page_name','add_new_patient');
		$page_id = $this->general_model->getPageID();
		$userRole = $this->general_model->getUserLoggedIn($this->session->userdata('username'));
		if(General::has_rights_to_access($page_id->page_id,$userRole->user_role) == FALSE){
			redirect(base_url().'access_denied');
		}
		// end of user restriction function
		
		$this->session->set_userdata(array(
				 'tab'			=>		'patient',
				 'module'		=>		'add_new_patient',
				 'subtab'		=>		'',
				 'submodule'	=>		''));
				 
				 
		$this->data['lastPatientID'] = $this->patient_model->lastPatientID();
		
		$this->load->view("app/patient/addPatient",$this->data);
	}
	
	function validate_patient(){
		if($this->patient_model->validate_patient()){
			$this->form_validation->set_message("validate_patient","Patient Already Exists.");
			return false;
		}else{
			return true;
		}
	}
	
	// function validate_email(){
	// 	if($this->patient_model->validate_email()){
	// 		$this->form_validation->set_message("validate_email","Email Address Already Exists.");
	// 		return false;
	// 	}else{
	// 		return true;
	// 	}
	// }
	
	public function save(){
		$this->form_validation->set_rules("lastname","Last Name","trim|xss_clean|required|callback_validate_patient");
		$this->form_validation->set_rules("firstname","First Name","trim|xss_clean|required");		
		// $this->form_validation->set_rules("email","Email Address","trim|xss_clean|valid_email|callback_validate_email");
		$this->form_validation->set_error_delimiters("<div class='alert alert-warning alert-dismissable'><i class='fa fa-warning'></i><button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>","</div>");
	
		if($this->form_validation->run()){
			
			//save the data
			$this->patient_model->save();
			
			//update employeeID autonumber();
			$this->patient_model->updateAutoNum();
			
			//logfile
			$value = $this->input->post('firstname')." ".$this->input->post('middlename')." ".$this->input->post('lastname');
			General::logfile('Patient Registration','INSERT',$value);
			
			$this->session->set_flashdata('message',"<div class='alert alert-success alert-dismissable'><i class='fa fa-check'></i><button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>Patient successfully Added!</div>");
			
			//redirect
			redirect(base_url().'app/patient');
			
			
		}else{
			$this->addPatient();	
		}	
	}
	
	public function edit($id = 0){
		if(isset($_POST['btnSubmit'])){
			
			$this->edit_save();
			
		}else{
			// user restriction function
				$this->session->set_userdata('page_name','modiffy_patient');
				$page_id = $this->general_model->getPageID();
				$userRole = $this->general_model->getUserLoggedIn($this->session->userdata('username'));
				if(General::has_rights_to_access($page_id->page_id,$userRole->user_role) == FALSE){
					redirect(base_url().'access_denied');
				}
				// end of user restriction function
				
			$this->data['patientInfo'] = $this->patient_model->getPatient($id); 
			$this->load->view('app/patient/editPatient',$this->data);	
		}
	}
	
	function validate_patient_edit(){
		if($this->patient_model->validate_patient_edit()){
			$this->form_validation->set_message("validate_patient_edit","Patient Already Exists.");
			return false;
		}else{
			return true;
		}
	}
	
	// function validate_email_edit(){
	// 	if($this->patient_model->validate_email_edit()){
	// 		$this->form_validation->set_message("validate_email_edit","Email Address Already Exists.");
	// 		return false;
	// 	}else{
	// 		return true;
	// 	}
	// }
	
	public function edit_save(){
		$this->form_validation->set_rules("lastname","Last Name","trim|xss_clean|required|callback_validate_patient_edit");
		$this->form_validation->set_rules("firstname","First Name","trim|xss_clean|required");	
		$this->form_validation->set_rules("middlename","Middle Name","trim|xss_clean");	
		// $this->form_validation->set_rules("email","Email Address","trim|xss_clean|valid_email|callback_validate_email_edit");	
		$this->form_validation->set_error_delimiters("<div class='alert alert-warning alert-dismissable'><i class='fa fa-warning'></i><button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>","</div>");
	
		if($this->form_validation->run()){
			
			//save the data
			$this->patient_model->update();
			
			//logfile
			$value = $this->input->post('firstname')." ".$this->input->post('middlename')." ".$this->input->post('lastname');
			General::logfile('Patient Management','UPDATE',$value);
			
			$this->session->set_flashdata('message',"<div class='alert alert-success alert-dismissable'><i class='fa fa-check'></i><button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>Patient successfully Updated!</div>");
			
			//redirect
			redirect(base_url().'app/patient',$this->data);
			
			
		}else{
			// user restriction function
				$this->session->set_userdata('page_name','modiffy_patient');
				$page_id = $this->general_model->getPageID();
				$userRole = $this->general_model->getUserLoggedIn($this->session->userdata('username'));
				if(General::has_rights_to_access($page_id->page_id,$userRole->user_role) == FALSE){
					redirect(base_url().'access_denied');
				}
				// end of user restriction function
				
			$this->data['patientInfo'] = $this->patient_model->getPatient($this->input->post('id')); 
			$this->load->view('app/patient/editPatient',$this->data);	
		}	
	}
	
	public function attachment($id){
		$this->data['patientAttachment'] = $this->patient_model->getPatientAttachment($id); 
		$this->data['patient_no'] = $id;
		$this->data['error'] = "";
		$this->data['message'] = $this->session->flashdata('message');
		$this->load->view('app/patient/attachment',$this->data);	
	}
	
	public function remove_attachment(){
		$attach_id = $this->uri->segment("4");
		$patient_no = $this->uri->segment("5");	
		
		
		
		$this->db->where('attach_id',$attach_id);
		$this->data = array("InActive"=>"1");
		$this->db->update("patient_attachment",$this->data);
		
		$this->session->set_flashdata('message',"<div class='alert alert-success alert-dismissable'><i class='fa fa-check'></i><button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>Attachment successfully removed!</div>");
		redirect(base_url().'app/patient/attachment/'.$patient_no,$this->data);
	}
	
	public function addAttachment($id){
		$this->data['patient_no'] = $id;
		$this->data['message'] = $this->session->flashdata('message');
		$this->load->view('app/patient/addAttachment',$this->data);	
	}
	
	public function upload_attachment(){
		$config = array(
					'allowed_types'		=>		'*',
					'upload_path'		=>		realpath('public/patient_attachment'),
					'max_size'			=>		3000
					);
		
		$this->load->library('upload', $config);
		
		if(!$this->upload->do_upload()){
			$this->session->set_flashdata('message',"<div class='alert alert-warning alert-dismissable'><button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>".$this->upload->display_errors()."</div>");
			redirect(base_url().'app/patient/addAttachment/'.$this->input->post('patient_no'),$this->data);
		}else{
			
			$image_data = $this->upload->data();
			$this->patient_model->uploadAttachment($image_data,$this->input->post('patient_no'));
			$this->session->set_flashdata('message',"<div class='alert alert-success alert-dismissable'><button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>Attachment successfully Uploaded</div>");
			redirect(base_url().'app/patient/attachment/'.$this->input->post('patient_no'),$this->data);
		}
	}
	
	public function upload_picture($id){
		$this->data['patient_no'] = $id;
		$this->data['patient'] = $this->patient_model->getPatient($id); 
		$this->data['error'] = "";
		$this->data['message'] = $this->session->flashdata('message');
		$this->load->view('app/patient/upload_picture',$this->data);	
	}
	
	public function upload_na(){
		$config = array(
					'allowed_types'		=>		'jpg|jpeg|gif|png',
					'upload_path'		=>		realpath('public/patient_picture'),
					'max_size'			=>		2000
					);
		
		$this->load->library('upload', $config);
		
		if(!$this->upload->do_upload()){
			//$this->session->set_flashdata('message',"<div class='alert alert-block'><a class='close' data-dismiss='alert' href='#'>&times;</a>".$this->upload->display_errors()."</div>");
			$this->session->set_flashdata('message',"<div class='alert alert-warning alert-dismissable'><button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>".$this->upload->display_errors()."</div>");
			redirect(base_url().'app/patient/upload_picture/'.$this->input->post('patient_no'),$this->data);
		}else{
			
			$image_data = $this->upload->data();
			$this->patient_model->uploadImg($image_data,$this->input->post('patient_no'));
			$this->session->set_flashdata('message',"<div class='alert alert-success alert-dismissable'><button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>Profile successfully Uploaded</div>");
			redirect(base_url().'app/patient/upload_picture/'.$this->input->post('patient_no'),$this->data);
		}
	}
	
	
	
	
	
	
	
	
	
}