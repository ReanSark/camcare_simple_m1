<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

require APPPATH.'controllers/general.php'; 

class Ipd extends General{

	private $limit = 10;

	public function __construct(){
		parent::__construct();
		$this->load->model("app/ipd_model");
		$this->load->model("app/opd_model");
		$this->load->model("app/billing_model");
		$this->load->model("general_model");
		$this->load->model("app/patient_model");
		if(General::is_logged_in() == FALSE){
            redirect(base_url().'login');    
        }
		General::variable();	
	}
	
	public function index($offset = 0){
		if (!$this->hasIpdEnquiryAccess()) {
			redirect(base_url().'access_denied');
			return;
		}

		$this->session->set_userdata(array(
			'tab' => 'patient',
			'module' => '',
			'subtab' => 'ipd',
			'submodule' => 'ipd_master'
		));

		$today = new DateTimeImmutable('today', new DateTimeZone('Asia/Phnom_Penh'));
		$todayDate = $today->format('Y-m-d');
		$filterError = '';
		$filters = array();
		$defaults = array(
			'search' => '',
			'cFrom' => '',
			'cTo' => '',
			'department' => '',
			'doctor' => '',
			'status' => 'Pending',
			'category' => '',
			'room' => '',
			'bed' => '',
			'date_field' => 'admission',
			'sort' => 'latest',
			'per_page' => '20'
		);

		// Read only scalar GET values. Empty dates are intentional (All Dates).
		foreach ($defaults as $key => $default) {
			$value = $this->input->get($key);
			if ($value === NULL) {
				$filters[$key] = $default;
			} elseif (!is_string($value)) {
				$filters[$key] = $default;
				$filterError = 'Invalid search filter. Please check your selections.';
			} else {
				$filters[$key] = trim($value);
			}
		}

		if (!in_array($filters['status'], array('', 'Pending', 'Discharged'), TRUE)) {
			$filters['status'] = '';
			$filterError = 'Please select a valid admission status.';
		}
		if (!in_array($filters['per_page'], array('10', '20', '50', '100'), TRUE)) {
			$filters['per_page'] = '20';
		}
		if (!in_array($filters['date_field'], array('admission', 'discharge'), TRUE)) {
			$filters['date_field'] = 'admission';
			$filterError = 'Please select a valid date type.';
		}
		if ($filters['date_field'] === 'discharge') {
			$filters['status'] = 'Discharged';
		}
		if (!in_array($filters['sort'], array('latest', 'oldest', 'name'), TRUE)) {
			$filters['sort'] = 'latest';
		}
		foreach (array('category', 'room', 'bed', 'department') as $idFilter) {
			if ($filters[$idFilter] !== '' && (!ctype_digit($filters[$idFilter]) || (int) $filters[$idFilter] < 1)) {
				$filters[$idFilter] = '';
				$filterError = 'Invalid room or department filter.';
			}
		}
		$perPage = (int) $filters['per_page'];

		// Either both dates are empty, or both must be valid and in order.
		// Do not run an unfiltered query for an invalid date range.
		if ($filters['cFrom'] !== '' || $filters['cTo'] !== '') {
			if (!$this->validEnquiryDate($filters['cFrom']) || !$this->validEnquiryDate($filters['cTo'])) {
				$filterError = 'Please enter both valid dates, or choose All Dates.';
			} elseif ($filters['cFrom'] > $filters['cTo']) {
				$filterError = 'From Date must be on or before To Date.';
			}
		}

		// Retain legacy session keys for any existing integrations, but
		// do not use the session as the source of search or pagination state.
		$this->session->set_userdata(array(
			'search_ipd' => $filters['search'],
			'search_ipd_cFrom' => $filters['cFrom'],
			'search_ipd_cTo' => $filters['cTo'],
			'search_ipd_department' => $filters['department'],
			'search_ipd_doctor' => $filters['doctor']
		));

		$uri_segment = 4;
		$rawOffset = (string) $this->uri->segment($uri_segment, '0');
		$offset = ctype_digit($rawOffset) ? (int) $rawOffset : 0;
		$totalRows = 0;
		$patients = array();
		$this->data['pagination'] = '';

		// Use the normalized filters in every page link, including First.
		// This also pins the dates when a user initially opens today's list.
		$queryString = '?' . http_build_query($filters, '', '&', PHP_QUERY_RFC3986);
		$listUrl = base_url().'app/ipd/index';

		if ($filterError === '') {
			$totalRows = (int) $this->ipd_model->count_all($filters);
			$lastOffset = $totalRows > 0 ? (int) floor(($totalRows - 1) / $perPage) * $perPage : 0;
			$offset = (int) floor(min($offset, $lastOffset) / $perPage) * $perPage;

			// Correct stale or invalid offsets, keeping the current filters.
			if ($rawOffset !== (string) $offset) {
				redirect($listUrl.($offset > 0 ? '/'.$offset : '').$queryString);
				return;
			}

			$patients = $this->ipd_model->getAll($perPage, $offset, $filters);

			$config['base_url'] = $listUrl.'/';
			$config['first_url'] = $listUrl.$queryString;
			$config['suffix'] = $queryString;
			$config['reuse_query_string'] = FALSE;
			$config['total_rows'] = $totalRows;
			$config['per_page'] = $perPage;
			$config['uri_segment'] = $uri_segment;
			$config['use_page_numbers'] = FALSE;
			$config['cur_page'] = $offset;
			$config['full_tag_open'] = '<ul class="pagination no-margin">';
			$config['full_tag_close'] = '</ul>';
			$config['first_link'] = '&laquo; First';
			$config['first_tag_open'] = '<li class="prev page">';
			$config['first_tag_close'] = '</li>';
			$config['last_link'] = 'Last &raquo;';
			$config['last_tag_open'] = '<li class="next page">';
			$config['last_tag_close'] = '</li>';
			$config['next_link'] = 'Next &rarr;';
			$config['next_tag_open'] = '<li class="next page">';
			$config['next_tag_close'] = '</li>';
			$config['prev_link'] = '&larr; Previous';
			$config['prev_tag_open'] = '<li class="prev page">';
			$config['prev_tag_close'] = '</li>';
			$config['cur_tag_open'] = '<li class="active"><a aria-current="page">';
			$config['cur_tag_close'] = '</a></li>';
			$config['num_tag_open'] = '<li class="page">';
			$config['num_tag_close'] = '</li>';

			$this->pagination->initialize($config);
			$this->data['pagination'] = $this->pagination->create_links();
		}

		$tmpl = array('table_open' => '<table class="table table-hover table-striped">');
		$this->table->set_template($tmpl);
		$this->table->set_empty("&nbsp;");
		$this->table->set_heading('IPD No','Patient No','Patient Name','Date Admit','LOS','Discharge Date','Department','Room &amp; Bed No.','Incharge Doctor','Status','Action');

		$writeFields = $this->ipdFormSecurity();
		foreach ($patients as $patient) {
			if ($patient->nStatus === 'Pending') {
				$nStatus = '<span class="label label-success">Checked In</span>';
				$discharge = '<form method="post" action="'.html_escape(base_url().'app/ipd/discharge').'" style="margin:0" onsubmit="return confirm(\'Discharge this patient and release the assigned bed?\');">'
					.$writeFields
					.'<input type="hidden" name="iop_no" value="'.html_escape((string) $patient->IO_ID).'">'
					.'<input type="hidden" name="patient_no" value="'.html_escape((string) $patient->patient_no).'">'
					.'<button type="submit" class="btn btn-xs btn-default">Discharge</button></form>';
			} elseif ($patient->nStatus === 'Discharged') {
				$nStatus = '<span class="label label-default">Discharged</span>';
				$discharge = 'Discharged';
			} else {
				$nStatus = '<span class="label label-warning">'.html_escape((string) $patient->nStatus).'</span>';
				$discharge = '';
			}

			$this->table->add_row(
				html_escape((string) $patient->IO_ID),
				html_escape((string) $patient->patient_no),
				html_escape((string) $patient->name),
				html_escape(date('M d, Y',strtotime($patient->date_visit)).' '.date('H:i:s',strtotime($patient->time_visit))),
				$this->ipdLos($patient, $today),
				!empty($patient->discharge_datetime) && $this->ipdDateValue(substr($patient->discharge_datetime, 0, 10)) ? html_escape($patient->discharge_datetime) : '&mdash;',
				html_escape((string) $patient->dept_name),
				html_escape('Rm '.(string) $patient->room_name.' Bed No.'.(string) $patient->bed_name),
				html_escape((string) $patient->doctor),
				$nStatus,
				$discharge
			);
		}

		$this->data['categories'] = $this->ipd_model->enquiryCategories();
		$this->data['rooms'] = $this->ipd_model->enquiryRooms();
		$this->data['beds'] = $this->ipd_model->enquiryBeds();
		$this->data['availableBeds'] = $this->ipd_model->availableBeds();
		$this->data['summary'] = $this->ipd_model->enquirySummary($todayDate);
		$this->data['summaryLinks'] = array(
			'admitted' => $listUrl,
			'admitted_today' => $listUrl.'?'.http_build_query(array('cFrom'=>$todayDate,'cTo'=>$todayDate,'status'=>'','date_field'=>'admission'), '', '&', PHP_QUERY_RFC3986),
			'discharged_today' => $listUrl.'?'.http_build_query(array('cFrom'=>$todayDate,'cTo'=>$todayDate,'status'=>'Discharged','date_field'=>'discharge'), '', '&', PHP_QUERY_RFC3986)
		);
		$this->data['filters'] = $filters;
		$this->data['filterError'] = $filterError;
		$this->data['datePresets'] = array(
			'Today' => array($todayDate, $todayDate),
			'Yesterday' => array($today->modify('-1 day')->format('Y-m-d'), $today->modify('-1 day')->format('Y-m-d')),
			'Last 7 Days' => array($today->modify('-6 days')->format('Y-m-d'), $todayDate),
			'This Month' => array($today->modify('first day of this month')->format('Y-m-d'), $today->modify('last day of this month')->format('Y-m-d')),
			'All Dates' => array('', '')
		);
		$this->data['totalRows'] = $totalRows;
		$this->data['firstRow'] = count($patients) > 0 ? $offset + 1 : 0;
		$this->data['lastRow'] = count($patients) > 0 ? $offset + count($patients) : 0;
		$this->data['message'] = $this->session->flashdata('message');
		$this->data['table'] = $this->table->generate();
		$this->load->view('app/ipd/index',$this->data);
	}

	private function validEnquiryDate($value){
		if (!preg_match('/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/D', $value)) {
			return FALSE;
		}
		$date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
		return $date !== FALSE && $date->format('Y-m-d') === $value && (int) $date->format('Y') >= 1000;
	}

	private function ipdWriteToken(){
		$token = $this->session->userdata('ipd_write_token');
		if (!is_string($token) || strlen($token) !== 64) {
			$token = bin2hex(random_bytes(32));
			$this->session->set_userdata('ipd_write_token', $token);
		}
		return $token;
	}

	private function validIpdWrite(){
		$token = $this->input->post('ipd_write_token');
		return $this->input->method(TRUE) === 'POST' && is_string($token)
			&& hash_equals($this->ipdWriteToken(), $token);
	}

	private function ipdFlash($ok, $message){
		$class = $ok ? 'success' : 'warning';
		$this->session->set_flashdata('message', '<div class="alert alert-'.$class.' alert-dismissable">'
			.'<button type="button" class="close" data-dismiss="alert">&times;</button>'
			.html_escape($message).'</div>');
	}

	private function ipdDateValue($value){
		if (!is_string($value) || !$this->validEnquiryDate($value)) {
			return NULL;
		}
		return new DateTimeImmutable($value, new DateTimeZone('Asia/Phnom_Penh'));
	}

	private function ipdLos($patient, DateTimeImmutable $today){
		$start = $this->ipdDateValue($patient->date_visit);
		$end = NULL;
		if ($patient->nStatus === 'Pending') {
			$end = $today;
		} elseif ($patient->nStatus === 'Discharged' && !empty($patient->discharge_datetime)) {
			$end = $this->ipdDateValue(substr($patient->discharge_datetime, 0, 10));
		}
		if (!$start || !$end || $end < $start) {
			return '&mdash;';
		}
		return 'Day '.($start->diff($end)->days + 1);
	}

	private function hasIpdEnquiryAccess(){
		$this->session->set_userdata('page_name','ipd_enquiry');
		$page = $this->general_model->getPageID();
		$user = $this->general_model->getUserLoggedIn($this->session->userdata('username'));
		return $page && $user && General::has_rights_to_access($page->page_id,$user->user_role);
	}

	private function ipdFormSecurity(){
		$html = '<input type="hidden" name="ipd_write_token" value="'.html_escape($this->ipdWriteToken()).'">';
		if ($this->config->item('csrf_protection')) {
			$html .= '<input type="hidden" name="'.html_escape($this->security->get_csrf_token_name())
				.'" value="'.html_escape($this->security->get_csrf_hash()).'">';
		}
		return $html;
	}

	public function discharge(){
		if (!$this->hasIpdEnquiryAccess()) {
			redirect(base_url().'access_denied');
			return;
		}
		// Old links must not mutate patient state on a GET request.
		// Direct staff to the matching enquiry row and its explicit POST action.
		if ($this->input->method(TRUE) !== 'POST') {
			$iopNo = (string) $this->uri->segment(4, '');
			$this->ipdFlash(FALSE, 'Use the Discharge button on the IPD Enquiry row to confirm discharge.');
			redirect(base_url().'app/ipd/index?'.http_build_query(array('search' => $iopNo, 'status' => 'Pending'), '', '&', PHP_QUERY_RFC3986));
			return;
		}
		if (!$this->validIpdWrite()) {
			$this->ipdFlash(FALSE, 'Your form has expired. Reload the IPD page and try again.');
			redirect(base_url().'app/ipd/index');
			return;
		}
		$result = $this->ipd_model->dischargePatient($this->input->post('iop_no'), $this->input->post('patient_no'));
		$this->ipdFlash($result['ok'], $result['message']);
		redirect(base_url().'app/ipd/index');
	}

	public function registration(){
		
		$this->session->set_userdata(array(
				 'tab'			=>		'patient',
				 'module'		=>		'',
				 'subtab'		=>		'ipd',
				 'submodule'	=>		'ipd_registration'));
				 
		$this->load->view("app/ipd/registration",$this->data);	
	}
	
	public function admit(){
		$this->session->set_userdata(array(
				 'tab'			=>		'patient',
				 'module'		=>		'',
				 'subtab'		=>		'ipd',
				 'submodule'	=>		'ipd_registration'));
				 
				 
		$patient_no = $this->uri->segment("4");
		
		$this->data['message'] = $this->session->flashdata('message');
		$this->data['patientInfo'] = $this->patient_model->getPatientInfo($patient_no);
		$this->data['room_category'] = $this->general_model->room_category();
		$this->data['lastIPDNo'] = $this->general_model->lastIPDNo();
		
		$this->load->view("app/ipd/admit",$this->data);		
	}

	public function print_ipd_registration(){
		$patient_no = $this->input->post('patient_no', TRUE);

		if (empty($patient_no)) {
			show_error('Patient number is required.', 400);
			return;
		}

		$this->data['patientInfo'] =
			$this->patient_model->getPatientInfo($patient_no);

		if (empty($this->data['patientInfo'])) {
			show_404();
			return;
		}

		$fields = array(
			'iopNo',
			'department',
			'doctor',
			'room_name',
			'bed_name',
			'prov_diagnosis',
			'complaint',
			'allergies',
			'warnings',
			'social_history',
			'family_history',
			'personal_history',
			'past_medical_history',
			'pulse_rate',
			'temperature',
			'height',
			'bp',
			'respiration',
			'weight',
			'sao2',
			'department_name',
			'doctor_name'
		);

		$printData = array();

		foreach ($fields as $field) {
			$printData[$field] = $this->input->post($field, TRUE);
		}

		$this->data['printData'] = $printData;

		$this->load->view(
			'app/ipd/print_ipd_registration',
			$this->data
		);
	}

	public function getRoomMaster(){
		
		$roomType = $this->uri->segment("4");
		$occupied = $this->uri->segment("5");	
		
		$this->data['getRoomMaster'] = $this->ipd_model->getRoomMaster($roomType,$occupied);
		$this->load->view("app/ipd/getRoomMaster",$this->data);
		
	}
	
	public function getBeds($room_id){
		
		$this->data['getBeds'] = $this->general_model->getBeds($room_id);
		$this->load->view("app/ipd/getBeds",$this->data);
		
	}
	
	public function getRoomMaster2(){
		
		$roomType = $this->uri->segment("4");
		$occupied = $this->uri->segment("5");	
		
		$this->data['getRoomMaster'] = $this->ipd_model->getRoomMaster($roomType,$occupied);
		$this->load->view("app/ipd/getRoomMaster2",$this->data);
		
	}
	
	public function getBeds2($room_id){
		
		$this->data['getBeds'] = $this->general_model->getBeds($room_id);
		$this->load->view("app/ipd/getBeds2",$this->data);
		
	}
	
	public function validate_ipd(){
		if($this->ipd_model->validate_ipd()){
			$this->form_validation->set_message("validate_ipd","IPD Patient Already Exists.");
			return false;
		}else{
			return true;
		}	
	}
	
	public function save_ipd(){
		$this->form_validation->set_rules("patient_no","Patient No.","trim|xss_clean|required|callback_validate_ipd");
		$this->form_validation->set_error_delimiters("<div class='alert alert-warning alert-dismissable'><i class='fa fa-warning'></i><button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>","</div>");
	
		if ($this->form_validation->run()) {
			$result = $this->ipd_model->saveAdmission();
			$this->ipdFlash($result['ok'], $result['message']);
			if ($result['ok']) {
				redirect(base_url().'app/ipd/index');
				return;
			}
		}
		$patientNo = $this->input->post('patient_no');
		redirect(base_url().'app/ipd/admit/'.rawurlencode(is_string($patientNo) ? $patientNo : ''));
	}

	public function delete_diagnos(){
		$id = $this->uri->segment("4");
		$iop_no = $this->uri->segment("5");
		$patient_no = $this->uri->segment("6");
		
		$this->session->set_flashdata('message',"<div class='alert alert-success alert-dismissable'><i class='fa fa-check'></i><button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>Diagnosis successfully Added!</div>");
		
		$this->db->query("update iop_diagnosis set InActive = 1 where iop_diag_id = ".$id);
		
		redirect(base_url().'app/ipd/diagnosis/'.$iop_no.'/'.$patient_no,$this->data);
	}
	
	public function view(){
		$iop_no = $this->uri->segment("4");
		$patient_no = $this->uri->segment("5");
		
		$this->data['getOPDPatient'] = $this->ipd_model->getIPDPatient($iop_no);
		$this->data['patientInfo'] = $this->patient_model->getPatientInfo($patient_no);
		
		$this->load->view("app/ipd/view",$this->data);	
	}
	
	public function printPrescription(){
		$iop_no = $this->uri->segment("4");
		$patient_no = $this->uri->segment("5");

		if (empty($iop_no) || empty($patient_no)) {
			show_404();
			return;
		}

		$this->data['getOPDPatient'] = $this->ipd_model->getIPDPatient($iop_no);
		$this->data['patientInfo'] = $this->patient_model->getPatientInfo($patient_no);

		// Ensure this admission belongs to the requested patient.
		if (empty($this->data['getOPDPatient']) || empty($this->data['patientInfo']) ||
			$this->data['getOPDPatient']->patient_no != $patient_no) {
			show_404();
			return;
		}

		// IPD diagnoses come from the IPD model; medication records use the
		// shared medication query already used by the IPD medication page.
		$this->data['patientDiagnosis'] = $this->ipd_model->patientDiagnosis($iop_no);
		$this->data['patientMedication'] = $this->opd_model->patientMedication($iop_no);

		$this->load->view("app/ipd/printPrescription", $this->data);
	}

	public function diagnosis(){
		$iop_no = $this->uri->segment("4");
		$patient_no = $this->uri->segment("5");
		
		$this->data['getOPDPatient'] = $this->ipd_model->getIPDPatient($iop_no);
		$this->data['patientInfo'] = $this->patient_model->getPatientInfo($patient_no);
		
		$this->data['diagnosisList'] = $this->ipd_model->diagnosisList($iop_no);
		$this->data['patientDiagnosis'] = $this->ipd_model->patientDiagnosis($iop_no);
		
		
		$this->load->view("app/ipd/diagnosis",$this->data);	
	}
	
	
	
	
	
	
	
	public function ipd_reg($patient_no){
		$this->data['lastOPDNo'] = $this->general_model->lastOPDNo();
		$this->data['message'] = "";
		$this->data['patientInfo'] = $this->patient_model->getPatientInfo($patient_no);
		$this->load->view("app/opd/opdReg",$this->data);	
	}
	
	public function admit_patient2($offset = 0){
		// user restriction function
				$this->session->set_userdata('page_name','ipd_registration');
				$page_id = $this->general_model->getPageID();
				$userRole = $this->general_model->getUserLoggedIn($this->session->userdata('username'));
				if(General::has_rights_to_access($page_id->page_id,$userRole->user_role) == FALSE){
					redirect(base_url().'access_denied');
				}
				// end of user restriction function			
				
		$uri_segment = 4;
		$offset = $this->uri->segment($uri_segment);
		
		$this->session->set_userdata(array(
				 'tab'			=>		'patient',
				 'module'		=>		'',
				 'subtab'		=>		'ipd',
				 'submodule'	=>		'ipd_registration'));	
		
		$patient = $this->opd_model->getAll_search($this->limit, $offset);
		
		$config['base_url'] = base_url().'app/opd/search_result/';
 		$config['total_rows'] = $this->opd_model->count_all_search();
 		$config['per_page'] = $this->limit;
		
		
		$config['uri_segment'] = $uri_segment;
		$config['full_tag_open'] = '<ul class="pagination pagination no-margin pull-right">';
		$config['full_tag_close'] = '</ul><!--pagination-->';

		$config['first_link'] = '&laquo; First';
		$config['first_tag_open'] = '<li class="prev page">';
		$config['first_tag_close'] = '</li>';

		$config['last_link'] = 'Last &raquo;';
		$config['last_tag_open'] = '<li class="next page">';
		$config['last_tag_close'] = '</li>';

		$config['next_link'] = 'Next &rarr;';
		$config['next_tag_open'] = '<li class="next page">';
		$config['next_tag_close'] = '</li>';

		$config['prev_link'] = '&larr; Previous';
		$config['prev_tag_open'] = '<li class="prev page">';
		$config['prev_tag_close'] = '</li>';

		$config['cur_tag_open'] = '<li class="active"><a href="">';
		$config['cur_tag_close'] = '</a></li>';

		$config['num_tag_open'] = '<li class="page">';
		$config['num_tag_close'] = '</li>';
		
		$this->pagination->initialize($config);
		$this->data['pagination'] = $this->pagination->create_links();
	
		$tmpl = array('table_open' => '<table class="table table-hover table-striped">');
        $this->table->set_template($tmpl);
		$this->table->set_empty("&nbsp;");
		$this->table->set_heading('Patient No', 'Patient Name','Gender','Civil Status','Age','Date Entry','Action');
		$i = 0 + $offset;
		
		
		foreach ($patient as $patient)
		{	
				$this->table->add_row( 
									anchor('app/patient/view/'.$patient->patient_no,$patient->patient_no),
									$patient->name, 
									$patient->gender, 
									$patient->civil_status, 
									$patient->age,
									date('M d, Y H:i:s',strtotime($patient->date_entry)), 
									anchor('app/opd/opd_reg/'.$patient->patient_no,'OPD Visit')
			);
		}
		$this->data['message'] = $this->session->flashdata('message');
		$this->data['table'] = $this->table->generate();

		$this->load->view('app/opd/search_result',$this->data);	
	}

	
	
	public function admit_patient($offset = 0){
		// user restriction function
				$this->session->set_userdata('page_name','ipd_registration');
				$page_id = $this->general_model->getPageID();
				$userRole = $this->general_model->getUserLoggedIn($this->session->userdata('username'));
				if(General::has_rights_to_access($page_id->page_id,$userRole->user_role) == FALSE){
					redirect(base_url().'access_denied');
				}
				// end of user restriction function		
				
		$this->session->set_userdata(array(
				 'tab'			=>		'patient',
				 'module'		=>		'',
				 'subtab'		=>		'ipd',
				 'submodule'	=>		'ipd_registration'));	
				 
		$uri_segment = 4;
		$offset = $this->uri->segment($uri_segment);
		
		$patient = $this->opd_model->getAll_search($this->limit, $offset);
		
		$config['base_url'] = base_url().'app/ipd/admit_patient/';
 		$config['total_rows'] = $this->opd_model->count_all_search();
 		$config['per_page'] = $this->limit;
		
		
		$config['uri_segment'] = $uri_segment;
		$config['full_tag_open'] = '<ul class="pagination pagination no-margin pull-right">';
		$config['full_tag_close'] = '</ul><!--pagination-->';

		$config['first_link'] = '&laquo; First';
		$config['first_tag_open'] = '<li class="prev page">';
		$config['first_tag_close'] = '</li>';

		$config['last_link'] = 'Last &raquo;';
		$config['last_tag_open'] = '<li class="next page">';
		$config['last_tag_close'] = '</li>';

		$config['next_link'] = 'Next &rarr;';
		$config['next_tag_open'] = '<li class="next page">';
		$config['next_tag_close'] = '</li>';

		$config['prev_link'] = '&larr; Previous';
		$config['prev_tag_open'] = '<li class="prev page">';
		$config['prev_tag_close'] = '</li>';

		$config['cur_tag_open'] = '<li class="active"><a href="">';
		$config['cur_tag_close'] = '</a></li>';

		$config['num_tag_open'] = '<li class="page">';
		$config['num_tag_close'] = '</li>';
		
		$this->pagination->initialize($config);
		$this->data['pagination'] = $this->pagination->create_links();
	
		$tmpl = array('table_open' => '<table class="table table-hover table-striped">');
        $this->table->set_template($tmpl);
		$this->table->set_empty("&nbsp;");
		$this->table->set_heading('Patient No', 'Patient Name','Gender','Civil Status','Age','Date Entry','Admit');
		$i = 0 + $offset;
		
		
		foreach ($patient as $patient)
		{	
				$this->table->add_row( 
									anchor('app/patient/view/'.$patient->patient_no,$patient->patient_no),
									$patient->name, 
									$patient->gender, 
									$patient->civil_status, 
									$patient->age,
									date('M d, Y H:i:s',strtotime($patient->date_entry)), 
									anchor('app/ipd/admit/'.$patient->patient_no,'Admit')
			);
		}
		$this->data['message'] = $this->session->flashdata('message');
		$this->data['table'] = $this->table->generate();

		$this->load->view('app/ipd/search_result',$this->data);	
	}

	public function validate_diagnosis()
{
    if ($this->opd_model->validate_diagnosis()) {
        $this->form_validation->set_message(
            'validate_diagnosis',
            'Diagnosis Already Exists.'
        );

        return false;
    }

    return true;
}
	
	public function save_diagnosis(){
		$this->form_validation->set_rules("diagnosis","Diagnosis","trim|xss_clean|required|callback_validate_diagnosis");
		$this->form_validation->set_error_delimiters("<div class='alert alert-warning alert-dismissable'><i class='fa fa-warning'></i><button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>","</div>");
	
		$opd_no = $this->input->post('opd_no');
		$patient_no = $this->input->post('patient_no');
		
		if($this->form_validation->run()){
			
			$this->opd_model->save_diagnosis();
			
			$this->session->set_flashdata('message',"<div class='alert alert-success alert-dismissable'><i class='fa fa-check'></i><button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>Diagnosis successfully Added!</div>");
			
			//redirect
			redirect(base_url().'app/ipd/diagnosis/'.$opd_no.'/'.$patient_no,$this->data);
			
			
		}else{
			redirect(base_url().'app/ipd/diagnosis/'.$opd_no.'/'.$patient_no,$this->data);
		}		
	}
	
	public function medication(){
		$iop_no = $this->uri->segment("4");
		$patient_no = $this->uri->segment("5");
		
		$this->data['getOPDPatient'] = $this->ipd_model->getIPDPatient($iop_no);
		$this->data['patientInfo'] = $this->patient_model->getPatientInfo($patient_no);
		
		$this->data['message'] = $this->session->flashdata('message');
		
		$this->data['medicineCategory'] = $this->opd_model->medicineCategory();
		
		
		$this->data['patientMedication'] = $this->opd_model->patientMedication($iop_no);
		
		
		$this->load->view("app/ipd/medication",$this->data);	
	}
	
	public function save_medication(){
		
		$this->data = array(
			'iop_id'		=>		$this->input->post('opd_no'),
			'medicine_id'	=>		$this->input->post('drug_name'),
			'instruction'	=>		$this->input->post('instruction'),
			'advice'		=>		$this->input->post('advice'),
			'days'			=>		$this->input->post('nDays'),
			'total_qty'		=>		$this->input->post('qty'),
			'morning'		=>		$this->input->post('morning'),
			'afternoon'		=>		$this->input->post('afternoon'),
			'evening'		=>		$this->input->post('evening'),
			'night'			=>		$this->input->post('night'),
			'meal'			=>		$this->input->post('meal'),
			'method'		=>		$this->input->post('method'),
			'measurement'	=>		$this->input->post('measurement'),
			'cPreparedBy'	=>		$this->session->userdata('user_id'),
			'dDate'			=>		date("Y-m-d h:i:s A"),
			'InActive'		=>		0
		);
		$this->db->insert("iop_medication",$this->data);
		
		$this->session->set_flashdata('message',"<div class='alert alert-success alert-dismissable'><i class='fa fa-check'></i><button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>Medication successfully Added!</div>");
		
		redirect(base_url().'app/ipd/medication/'.$this->input->post('opd_no').'/'.$this->input->post('patient_no'),$this->data);
		
	}
	
	public function delete_medication(){
		$id = $this->uri->segment("4");
		$iop_no = $this->uri->segment("5");
		$patient_no = $this->uri->segment("6");
		
		$this->db->query("update iop_medication set InActive = 1 where iop_med_id = ".$id);
		
		redirect(base_url().'app/ipd/medication/'.$iop_no.'/'.$patient_no,$this->data);
	}
	
	public function complain(){
		$iop_no = $this->uri->segment("4");
		$patient_no = $this->uri->segment("5");
		
		$this->data['getOPDPatient'] = $this->ipd_model->getIPDPatient($iop_no);
		$this->data['patientInfo'] = $this->patient_model->getPatientInfo($patient_no);
		
		$this->data['ComplainList'] = $this->opd_model->ComplainList();
		
		$this->data['patientComplain'] = $this->opd_model->patientComplain($iop_no);
		
		
		$this->load->view("app/ipd/complain",$this->data);	
	}
	
	public function save_complain(){
		$this->form_validation->set_rules("complain","Complain","trim|xss_clean|required");
		$this->form_validation->set_error_delimiters("<div class='alert alert-warning alert-dismissable'><i class='fa fa-warning'></i><button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>","</div>");
	
		$opd_no = $this->input->post('opd_no');
		$patient_no = $this->input->post('patient_no');
		
		if($this->form_validation->run()){
			
			$this->opd_model->save_complain();
			
			$this->session->set_flashdata('message',"<div class='alert alert-success alert-dismissable'><i class='fa fa-check'></i><button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>Complain successfully Added!</div>");
			
			//redirect
			redirect(base_url().'app/ipd/complain/'.$opd_no.'/'.$patient_no,$this->data);
			
			
		}else{
			redirect(base_url().'app/ipd/complain/'.$opd_no.'/'.$patient_no,$this->data);
		}		
	}
	
	public function delete_complain(){
		$id = $this->uri->segment("4");
		$iop_no = $this->uri->segment("5");
		$patient_no = $this->uri->segment("6");
		
		$this->db->query("update iop_complaints set InActive = 1 where iop_comp_id = ".$id);
		
		redirect(base_url().'app/ipd/complain/'.$iop_no.'/'.$patient_no,$this->data);
	}
	
	public function vitalSign(){
		if(isset($_POST['btnSave'])){
			$this->data = array(
				'iop_id'		=>		$this->input->post('opd_no'),
				'dDate'			=>		$this->input->post('dDate'),
				'dDateTime'		=>		$this->input->post('dDate')." ".$this->input->post('cTime'),
				'pulse_rate'	=>		$this->input->post('pulse_rate'),
				'temperature'	=>		$this->input->post('temperature'),
				'height'		=>		$this->input->post('height'),
				'bp'			=>		$this->input->post('bp'),
				'respiration'	=>		$this->input->post('respiration'),
				'weight'		=>		$this->input->post('weight'),
				'sao2'			=>		$this->input->post('sao2'),
				'cPreparedBy'	=>		$this->session->userdata('user_id'),
				'InActive'		=>		0
			);
			$this->db->insert('iop_vital_parameters',$this->data);
			
			$this->session->set_flashdata('message',"<div class='alert alert-success alert-dismissable'><i class='fa fa-check'></i><button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>Vital Parameters successfully Added!</div>");
			
			//redirect
			redirect(base_url().'app/ipd/vitalSign/'.$this->input->post('opd_no').'/'.$this->input->post('patient_no'),$this->data);
			
		}else{
			$iop_no = $this->uri->segment("4");
			$patient_no = $this->uri->segment("5");
		
			$this->data['getOPDPatient'] = $this->ipd_model->getIPDPatient($iop_no);
			$this->data['patientInfo'] = $this->patient_model->getPatientInfo($patient_no);		
			$this->data['getVital'] = $this->opd_model->getVital($iop_no);
			$this->data['message'] = $this->session->flashdata('message');
		
			$this->load->view("app/ipd/vitalSign",$this->data);	
		}
	}
	
	public function delete_vital(){
		$id = $this->uri->segment("4");
		$iop_no = $this->uri->segment("5");
		$patient_no = $this->uri->segment("6");
		
		$this->session->set_flashdata('message',"<div class='alert alert-success alert-dismissable'><i class='fa fa-check'></i><button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>Vital Parameters successfully Deleted!</div>");
		
		$this->db->query("update iop_vital_parameters set InActive = 1 where vital_id = ".$id);
		
		redirect(base_url().'app/ipd/vitalSign/'.$iop_no.'/'.$patient_no,$this->data);
	}
	
	public function save_vital(){
		$iop_no = $this->input->post('opd_no');
		$patient_no = $this->input->post('patient_no');
		
		$this->data = array(
			'pulse_rate'		=>	$this->input->post('pulse_rate'),
			'temperature'		=>	$this->input->post('temperature'),
			'height'			=>	$this->input->post('height'),
			'bp'				=>	$this->input->post('bp'),
			'respiration'		=>	$this->input->post('respiration'),
			'weight'			=>	$this->input->post('weight'),
			'sao2'				=>	$this->input->post('sao2')
		);
		$this->db->where("IO_ID",$iop_no);
		$this->db->update("patient_details_iop",$this->data);
		
		$this->session->set_flashdata('message',"<div class='alert alert-success alert-dismissable'><i class='fa fa-check'></i><button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>Vital Sign successfully Updated!</div>");
			
		$this->data['getOPDPatient'] = $this->ipd_model->getIPDPatient($iop_no);
		$this->data['patientInfo'] = $this->patient_model->getPatientInfo($patient_no);	
			
		//redirect
		redirect(base_url().'app/ipd/vitalSign/'.$iop_no.'/'.$patient_no,$this->data);
	}
	
	public function patientHistory(){
		$iop_no = $this->uri->segment("4");
		$patient_no = $this->uri->segment("5");
		
		$this->data['getOPDPatient'] = $this->ipd_model->getIPDPatient($iop_no);
		$this->data['patientInfo'] = $this->patient_model->getPatientInfo($patient_no);		
		$this->data['message'] = $this->session->flashdata('message');
		
		$this->load->view("app/ipd/patientHistory",$this->data);	
	}
	
	public function save_patientHistory(){
		$iop_no = $this->input->post('opd_no');
		$patient_no = $this->input->post('patient_no');
		
		$this->data = array(
			'allergies'				=>	$this->input->post('allergies'),
			'warnings'				=>	$this->input->post('warnings'),
			'social_history'		=>	$this->input->post('social_history'),
			'family_history'		=>	$this->input->post('family_history'),
			'personal_history'		=>	$this->input->post('personal_history'),
			'past_medical_history'	=>	$this->input->post('past_medical_history')
		);
		$this->db->where("IO_ID",$iop_no);
		$this->db->update("patient_details_iop",$this->data);
		
		$this->session->set_flashdata('message',"<div class='alert alert-success alert-dismissable'><i class='fa fa-check'></i><button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>Patient History successfully Updated!</div>");
			
		$this->data['getOPDPatient'] = $this->ipd_model->getIPDPatient($iop_no);
		$this->data['patientInfo'] = $this->patient_model->getPatientInfo($patient_no);	
			
		//redirect
		redirect(base_url().'app/ipd/patientHistory/'.$iop_no.'/'.$patient_no,$this->data);
	}
	
	public function discharge_summary(){
		$iop_no = $this->uri->segment("4");
		$patient_no = $this->uri->segment("5");
		
		$this->data['getOPDPatient'] = $this->opd_model->getOPDPatient($iop_no);
		$this->data['get_discharge_summary'] = $this->opd_model->get_discharge_summary($iop_no);
		$this->data['patientInfo'] = $this->patient_model->getPatientInfo($patient_no);		
		$this->data['getConditionDis'] = $this->general_model->getConditionDis();
		$this->data['message'] = $this->session->flashdata('message');
		
		$this->load->view("app/ipd/discharge_summary",$this->data);	
	}
	
	public function save_discharge_summary(){
		$this->db->query("delete from iop_discharge_summary where iop_id = '".$this->input->post('opd_no')."'");
		
		$this->data = array(
			'iop_id'					=>		$this->input->post('opd_no'),
			'dDate'						=>		date("Y-m-d"),
			'dDateTime'					=>		date("Y-m-d h:i:s"),
			'reason_admission'			=>		$this->input->post('reason_admission'),
			'condition_upon_discharge'	=>		$this->input->post('condition'),
			'admitting_impression'		=>		$this->input->post('admitting_impression'),
			'final_diagnosis'			=>		$this->input->post('final_diagnosis'),
			'physical_exam_findings'	=>		$this->input->post('physical_exam_findings'),
			'course_ward'				=>		$this->input->post('course_ward'),
			'InActive'					=>		0
		);
		//$this->db->where("iop_id",$this->input->post('opd_no'));
		$this->db->insert("iop_discharge_summary",$this->data);
		
		$this->session->set_flashdata('message',"<div class='alert alert-success alert-dismissable'><i class='fa fa-check'></i><button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>Discharge summary successfully Added!</div>");
		
		redirect(base_url().'app/ipd/discharge_summary/'.$this->input->post('opd_no').'/'.$this->input->post('patient_no'),$this->data);
	}
	
	public function progress_note(){
		if(isset($_POST['btnSave'])){
			$this->ipd_model->save_progress_note();
			
			$this->session->set_flashdata('message',"<div class='alert alert-success alert-dismissable'><i class='fa fa-check'></i><button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>Progress Notes successfully Added!</div>");
		
			redirect(base_url().'app/ipd/progress_note/'.$this->input->post('opd_no').'/'.$this->input->post('patient_no'),$this->data);
		}else{
			$iop_no = $this->uri->segment("4");
			$patient_no = $this->uri->segment("5");
		
			$this->data['getOPDPatient'] = $this->opd_model->getOPDPatient($iop_no);
			$this->data['getProgressNote'] = $this->opd_model->getProgressNote($iop_no);
			$this->data['patientInfo'] = $this->patient_model->getPatientInfo($patient_no);	
			$this->data['message'] = $this->session->flashdata('message');
		
			$this->load->view("app/ipd/progress_note",$this->data);	
		}
	}
	
	public function delete_progress(){
		$id = $this->uri->segment("4");
		$iop_no = $this->uri->segment("5");
		$patient_no = $this->uri->segment("6");
		
		$this->db->query("update iop_progress_note set InActive = 1 where progress_id = ".$id);
		
		redirect(base_url().'app/ipd/progress_note/'.$iop_no.'/'.$patient_no,$this->data);
	}
	
	public function intake_output(){
		$iop_no = $this->uri->segment("4");
		$patient_no = $this->uri->segment("5");
		
		$this->data['getOPDPatient'] = $this->opd_model->getOPDPatient($iop_no);
		$this->data['patientInfo'] = $this->patient_model->getPatientInfo($patient_no);	
		$this->data['message'] = $this->session->flashdata('message');
		
		$this->data['getIntake'] = $this->ipd_model->getIntake($iop_no);
		$this->data['getOutput'] = $this->ipd_model->getOutput($iop_no);
		
		$this->load->view("app/ipd/intake_output",$this->data);	
	}
	
	public function save_intake(){
		$this->data = array(
			'iop_id'		=>		$this->input->post('opd_no'),
			'particulars'	=>		$this->input->post('particular'),
			'IV_fluids'		=>		$this->input->post('fluids'),
			'oral'			=>		$this->input->post('oral'),
			'no_stool'		=>		$this->input->post('no_stool'),
			'no_urine'		=>		$this->input->post('no_urine'),
			'dDate'			=>		$this->input->post('dDate'),
			'dDateTime'		=>		$this->input->post('dDate')." ".$this->input->post('cTime'),
			'cPreparedBy'	=>		$this->session->userdata('user_id'),
			'InActive'		=>		0
		);	
		$this->db->insert("iop_intake_record",$this->data);
		
		$this->session->set_flashdata('message',"<div class='alert alert-success alert-dismissable'><i class='fa fa-check'></i><button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>Intake Record successfully Added!</div>");
		
		redirect(base_url().'app/ipd/intake_output/'.$this->input->post('opd_no').'/'.$this->input->post('patient_no'),$this->data);
	}
	
	public function delete_intake(){
		$id = $this->uri->segment("4");
		$iop_no = $this->uri->segment("5");
		$patient_no = $this->uri->segment("6");
		
		$this->db->query("update iop_intake_record set InActive = 1 where intake_id = ".$id);
		
		$this->session->set_flashdata('message',"<div class='alert alert-success alert-dismissable'><i class='fa fa-check'></i><button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>Intake Record successfully Deleted!</div>");
		
		redirect(base_url().'app/ipd/intake_output/'.$iop_no.'/'.$patient_no,$this->data);
	}
	
	public function save_output(){
		$this->data = array(
			'iop_id'		=>		$this->input->post('opd_no'),
			'urine'			=>		$this->input->post('urine'),
			'feaces'		=>		$this->input->post('feaces'),
			'respitation'	=>		$this->input->post('respitation'),
			'skin'			=>		$this->input->post('skin'),
			'dDate'			=>		$this->input->post('dDate2'),
			'dDateTime'		=>		$this->input->post('dDate2')." ".$this->input->post('cTime2'),
			'cPreparedBy'	=>		$this->session->userdata('user_id'),
			'InActive'		=>		0
		);	
		$this->db->insert("iop_output_record",$this->data);
		
		$this->session->set_flashdata('message',"<div class='alert alert-success alert-dismissable'><i class='fa fa-check'></i><button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>Output Record successfully Added!</div>");
		
		redirect(base_url().'app/ipd/intake_output/'.$this->input->post('opd_no').'/'.$this->input->post('patient_no'),$this->data);
	}
	
	public function delete_output(){
		$id = $this->uri->segment("4");
		$iop_no = $this->uri->segment("5");
		$patient_no = $this->uri->segment("6");
		
		$this->db->query("update iop_output_record set InActive = 1 where output_id = ".$id);
		
		$this->session->set_flashdata('message',"<div class='alert alert-success alert-dismissable'><i class='fa fa-check'></i><button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>Output Record successfully Deleted!</div>");
		
		redirect(base_url().'app/ipd/intake_output/'.$iop_no.'/'.$patient_no,$this->data);
	}
	
	public function nurse_progress_note(){
		if(isset($_POST['btnSave'])){
			$this->data = array(
				'iop_id'		=>		$this->input->post('opd_no'),
				'dDate'			=>		$this->input->post('dDate'),
				'dDateTime'		=>		$this->input->post('dDate')." ".$this->input->post('cTime'),
				'focus'			=>		$this->input->post('focus'),
				'notes'			=>		$this->input->post('notes'),
				'cPreparedBy'	=>		$this->session->userdata('user_id'),
				'InActive'		=>		0
			);
			$this->db->insert('iop_nurse_notes',$this->data);
			
			$this->session->set_flashdata('message',"<div class='alert alert-success alert-dismissable'><i class='fa fa-check'></i><button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>Notes successfully Added!</div>");
		
			redirect(base_url().'app/ipd/nurse_progress_note/'.$this->input->post('opd_no').'/'.$this->input->post('patient_no'),$this->data);
		}else{
			$iop_no = $this->uri->segment("4");
			$patient_no = $this->uri->segment("5");
		
			$this->data['getOPDPatient'] = $this->opd_model->getOPDPatient($iop_no);
			$this->data['getNurseProgressNote'] = $this->opd_model->getNurseProgressNote($iop_no);
			$this->data['patientInfo'] = $this->patient_model->getPatientInfo($patient_no);	
			$this->data['message'] = $this->session->flashdata('message');
		
			$this->load->view("app/ipd/nurse_progress_note",$this->data);	
		}
	}
	
	public function delete_nurse_progress(){
		$id = $this->uri->segment("4");
		$iop_no = $this->uri->segment("5");
		$patient_no = $this->uri->segment("6");
		
		$this->db->query("update iop_nurse_notes set InActive = 1 where nurse_notes_id = ".$id);
		
		$this->session->set_flashdata('message',"<div class='alert alert-success alert-dismissable'><i class='fa fa-check'></i><button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>Notes successfully Deleted!</div>");
		
		redirect(base_url().'app/ipd/nurse_progress_note/'.$iop_no.'/'.$patient_no,$this->data);
	}
	
	public function operation_theater(){
		if(isset($_POST['btnSave'])){
			$this->db->query("delete from iop_operation_theater where iop_id = '".$this->input->post('opd_no')."'");
			
			$this->data = array(
				'iop_id'				=>		$this->input->post('opd_no'),
				'dDate_from'			=>		$this->input->post('dDate_from'),
				'dTime_from'			=>		$this->input->post('dTime_from'),
				'dDate_to'				=>		$this->input->post('dDate_to'),
				'dTime_to'				=>		$this->input->post('dTime_to'),
				'operation_name'		=>		$this->input->post('operation_name'),
				'diagnosis'				=>		$this->input->post('diagnosis'),
				'name_of_surgeon'		=>		$this->input->post('surgeon'),
				'name_of_anesthesia'	=>		$this->input->post('anesthesia'),
				'assistant_name1'		=>		$this->input->post('assistant1'),
				'assistant_name2'		=>		$this->input->post('assistant2'),
				'assistant_name3'		=>		$this->input->post('assistant3'),
				'assistant_name4'		=>		$this->input->post('assistant4'),
				'operation_procedure'	=>		$this->input->post('operation_procedure'),
				'notes'					=>		$this->input->post('notes'),
				'InActive'				=>		0
			);
			$this->db->insert('iop_operation_theater',$this->data);
			
			$this->session->set_flashdata('message',"<div class='alert alert-success alert-dismissable'><i class='fa fa-check'></i><button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>Operation Theater successfully Saved!</div>");
		
			redirect(base_url().'app/ipd/operation_theater/'.$this->input->post('opd_no').'/'.$this->input->post('patient_no'),$this->data);
		}else{
			$iop_no = $this->uri->segment("4");
			$patient_no = $this->uri->segment("5");
		
			$this->data['getOPDPatient'] = $this->opd_model->getOPDPatient($iop_no);
			$this->data['patientInfo'] = $this->patient_model->getPatientInfo($patient_no);
			$this->data['message'] = $this->session->flashdata('message');
			
			$this->data['particular_cat'] = $this->billing_model->particular_cat();
			$this->data['medicine_cat'] = $this->billing_model->medicine_cat();
			
			$this->data['getOperationTheater'] = $this->opd_model->getOperationTheater($iop_no);
			$this->data['room_category'] = $this->general_model->room_category();
			
			$this->data['surgery_list'] = $this->general_model->surgery_list();
			$this->load->view("app/ipd/operation_theater",$this->data);	
		}
	}
	
	public function room_transfer(){
		if ($this->input->method(TRUE) === 'POST') {
			$iopNo = $this->input->post('opd_no');
			$patientNo = $this->input->post('patient_no');
			if (!is_string($iopNo) || $iopNo === '' || !is_string($patientNo) || $patientNo === '') {
				show_error('Invalid admission.', 400);
				return;
			}
			if (!$this->validIpdWrite() || $this->session->userdata('emr_viewing') != '') {
				$this->ipdFlash(FALSE, 'This form is expired or read-only. Reload the patient page.');
			} else {
				$result = $this->ipd_model->transferPatient($iopNo, $patientNo,
					$this->input->post('roomType'), $this->input->post('room_name'),
					$this->input->post('bed_name'), $this->input->post('current_bed_id'), $this->input->post('reason'));
				$this->ipdFlash($result['ok'], $result['message']);
			}
			redirect(base_url().'app/ipd/room_transfer/'.rawurlencode($iopNo).'/'.rawurlencode($patientNo));
			return;
		}

		$iopNo = $this->uri->segment(4);
		$patientNo = $this->uri->segment(5);
		if (!is_string($iopNo) || !is_string($patientNo) || $iopNo === '' || $patientNo === '') {
			show_404();
			return;
		}
		$visit = $this->ipd_model->getIPDPatient($iopNo, $patientNo);
		if (!$visit || (string) $visit->patient_no !== (string) $patientNo) {
			show_404();
			return;
		}
		$this->data['getOPDPatient'] = $visit;
		$this->data['patientInfo'] = $this->patient_model->getPatientInfo($patientNo);
		if (!$this->data['patientInfo']) {
			show_404();
			return;
		}
		$this->data['message'] = $this->session->flashdata('message');
		$this->data['room_transfer'] = $this->ipd_model->room_transfer($iopNo);
		$this->data['canTransfer'] = $visit->nStatus === 'Pending' && $this->session->userdata('emr_viewing') == '';
		$this->data['transferBeds'] = $this->data['canTransfer'] ? $this->ipd_model->availableBeds() : array();
		$this->data['writeFields'] = $this->ipdFormSecurity();
		$this->load->view('app/ipd/room_transfer',$this->data);
	}

	// Retain the old route, but completed bed history is immutable. Re-transfer
	// to correct the current location instead of deleting an occupancy event.
	public function delete_room_transfer(){
		$this->ipdFlash(FALSE, 'Room transfer history is protected. To correct the location, perform a new transfer.');
		$iopNo = (string) $this->uri->segment(5, '');
		$patientNo = (string) $this->uri->segment(6, '');
		redirect(base_url().'app/ipd/room_transfer/'.rawurlencode($iopNo).'/'.rawurlencode($patientNo));
	}

	public function bed_side_procedure(){
		if(isset($_POST['btnSubmit'])){
			
			$this->data = array(
				'iop_id'				=>		$this->input->post('opd_no'),
				'dDate'					=>		date("Y-m-d"),
				'dDateTime'				=>		date("Y-m-d h:i:s A"),
				'cItem_id'				=>		$this->input->post('particular'),
				'qty'					=>		$this->input->post('qty'),
				'notes'					=>		$this->input->post('remarks'),
				'cPreparedBy'			=>		$this->session->userdata('user_id'),
				'InActive'				=>		0
			);
			$this->db->insert('iop_bed_side_procedure',$this->data);
			
			$this->session->set_flashdata('message',"<div class='alert alert-success alert-dismissable'><i class='fa fa-check'></i><button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>Bed Side Procedure successfully Saved!</div>");
		
			redirect(base_url().'app/ipd/bed_side_procedure/'.$this->input->post('opd_no').'/'.$this->input->post('patient_no'),$this->data);
			
		}else{
			$iop_no = $this->uri->segment("4");
			$patient_no = $this->uri->segment("5");
		
			$this->data['getOPDPatient'] = $this->opd_model->getOPDPatient($iop_no);
			$this->data['patientInfo'] = $this->patient_model->getPatientInfo($patient_no);
			$this->data['message'] = $this->session->flashdata('message');
			$this->data['getServices'] = $this->opd_model->getServices($iop_no);
			
			$this->data['particular_cat'] = $this->billing_model->particular_cat();
			
			$this->load->view("app/ipd/bed_side_procedure",$this->data);			
		}
	}
	
	public function delete_bed_side(){
		$id = $this->uri->segment("4");
		$iop_no = $this->uri->segment("5");
		$patient_no = $this->uri->segment("6");
		
		$this->db->query("update iop_bed_side_procedure set InActive = 1 where bed_pro_id = ".$id);
		
		$this->session->set_flashdata('message',"<div class='alert alert-success alert-dismissable'><i class='fa fa-check'></i><button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>Bed Side Procedure successfully Deleted!</div>");
		
		redirect(base_url().'app/ipd/bed_side_procedure/'.$iop_no.'/'.$patient_no,$this->data);
	}
	
	public function laboratory(){
		$iop_no = $this->uri->segment("4");
		$patient_no = $this->uri->segment("5");
		
		$this->data['getOPDPatient'] = $this->ipd_model->getIPDPatient($iop_no);
		$this->data['patientInfo'] = $this->patient_model->getPatientInfo($patient_no);
		
		$this->data['message'] = $this->session->flashdata('message');
		
		//list of category
		$this->data['particular_cat'] = $this->billing_model->particular_cat();
		
		
		$this->data['patient_lab'] = $this->opd_model->patient_lab($iop_no);
		
		
		$this->load->view("app/ipd/laboratory",$this->data);	
	}
	
	public function save_laboratory(){
		$this->data = array(
				'iop_id'				=>		$this->input->post('opd_no'),
				'dDate'					=>		$this->input->post('dDate'),
				'dDateTime'				=>		$this->input->post('dDate')." ".$this->input->post('cTime'),
				'category_id'			=>		$this->input->post('category'),
				'laboratory_id'			=>		$this->input->post('particular'),
				'findings'				=>		$this->input->post('findings'),
				'result'				=>		$this->input->post('results'),
				'doctor'				=>		$this->input->post('doctor'),
				'InActive'				=>		0
			);
			$this->db->insert('iop_laboratory',$this->data);
			
			$this->session->set_flashdata('message',"<div class='alert alert-success alert-dismissable'><i class='fa fa-check'></i><button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>Laboratory successfully Saved!</div>");
		
			redirect(base_url().'app/ipd/laboratory/'.$this->input->post('opd_no').'/'.$this->input->post('patient_no'),$this->data);
	}
	
	public function delete_lab(){
		$id = $this->uri->segment("4");
		$iop_no = $this->uri->segment("5");
		$patient_no = $this->uri->segment("6");
		
		$this->session->set_flashdata('message',"<div class='alert alert-success alert-dismissable'><i class='fa fa-check'></i><button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>Laboratory successfully Deleted!</div>");
		
		$this->db->query("update iop_laboratory set InActive = 1 where io_lab_id = ".$id);
		
		redirect(base_url().'app/ipd/laboratory/'.$iop_no.'/'.$patient_no,$this->data);
	}
	
	
	
	
	
	
	
	
	
}