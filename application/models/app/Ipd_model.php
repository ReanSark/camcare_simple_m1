<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed'); 

class Ipd_model extends CI_Model{
	
	public function __construct(){
		parent::__construct();	
	}
	
	public function getRoomMaster($roomType,$occupied){
		$this->db->select("
				A.room_master_id,
				B.floor_name,
				A.room_name,
				C.category_name
		");
		
		if($occupied == "all"){
			$where = "A.category_id = '".$roomType."'";
		}else if($occupied == "occupied"){
			$where = "A.category_id = '".$roomType."' and D.nStatus = 'Occupied' ";
		}else if($occupied == "unoccupied"){
			$where = "A.category_id = '".$roomType."' and D.nStatus = 'Vacant' ";
		}else{
			$where = "A.category_id = '".$roomType."'";	
		}
		
		$this->db->where($where);
		$this->db->order_by("A.room_name","ASC");
		$this->db->join("floor B","B.floor_id = A.floor","left outer");
		$this->db->join("room_category C","C.category_id = A.category_id","left outer");
		$this->db->join("room_beds D","D.room_master_id = A.room_master_id","left outer");
		$this->db->group_by(array('A.room_master_id','B.floor_name','A.room_name','C.category_name'));
		$query = $this->db->get("room_master A");
		return $query->result();
	}
	
	public function validate_ipd(){
		$this->db->where(array(
			'patient_no'		=>		$this->input->post('patient_no'),
			'nStatus'			=>		'Pending',
			'patient_type'		=>		'IPD',
			'InActive'			=>		0
		));
		$query = $this->db->get("patient_details_iop");
		if($query->num_rows() > 0){
			return true;
		}else{
			return false;
		}
	}
	
	public function updateBed(){
		return $this->claimBed($this->input->post('bed_no'), $this->input->post('iopNo'));
	}

	public function save(DateTimeImmutable $now = NULL){
		$now = $now ?: $this->cambodiaNow();
		$this->data = array(
			'IO_ID'						=>		$this->input->post('iopNo'),
			'patient_no'				=>		$this->input->post('patient_no'),
			'patient_type'				=>		'IPD',
			'date_visit'				=>		$now->format('Y-m-d'),
			'time_visit'				=>		$now->format('H:i:s'),
			'doctor_id'					=>		$this->input->post('doctor'),
			'refferal_doctor'			=>		0,
			'room_id'					=>		$this->input->post('bed_no'),
			'department_id'				=>		$this->input->post('department'),
			'provisional_diagnosis'		=>		$this->input->post('prov_diagnosis'),
			'complaints'				=>		$this->input->post('complaint'),
			'allergies'					=>		$this->input->post('allergies'),
			'warnings'					=>		$this->input->post('warnings'),
			'social_history'			=>		$this->input->post('social_history'),
			'family_history'			=>		$this->input->post('family_history'),
			'personal_history'			=>		$this->input->post('personal_history'),
			'past_medical_history'		=>		$this->input->post('past_medical_history'),
			'pulse_rate'				=>		$this->input->post('pulse_rate'),
			'temperature'				=>		$this->input->post('temperature'),
			'height'					=>		$this->input->post('height'),
			'bp'						=>		$this->input->post('bp'),
			'respiration'				=>		$this->input->post('respiration'),
			'weight'					=>		$this->input->post('weight'),
			'sao2'						=>		$this->input->post('sao2'),
			'nStatus'					=>		'Pending',
			'InActive'					=>		0,
			'isPaid'					=>		0
		);	
		
		$this->db->insert("patient_details_iop",$this->data);
	}
	
	// Shared admission/transfer/discharge transaction. Never overwrite another
	// visit's bed assignment, or leave a partially completed room change.
	private function bedResult($ok, $message){
		return array('ok' => $ok, 'message' => $message);
	}

	private function bedTransaction(callable $work){
		$debug = $this->db->db_debug;
		$this->db->db_debug = FALSE;
		$started = FALSE;
		try {
			$started = $this->db->trans_begin();
			if (!$started) {
				return $this->bedResult(FALSE, 'Could not start the bed transaction. Please try again.');
			}
			$result = $work();
			if (!$result['ok'] || !$this->db->trans_status()) {
				$dbFailed = !$this->db->trans_status();
				$this->db->trans_rollback();
				return $dbFailed
					? $this->bedResult(FALSE, 'The change could not be saved. No partial bed change was kept. Please retry.')
					: $result;
			}
			if (!$this->db->trans_commit()) {
				$this->db->trans_rollback();
				return $this->bedResult(FALSE, 'Could not confirm the change. Reload the patient before retrying.');
			}
			return $result;
		} catch (Throwable $e) {
			if ($started) {
				$this->db->trans_rollback();
			}
			log_message('error', 'IPD bed transaction failed.');
			return $this->bedResult(FALSE, 'Could not complete the change. Reload the patient before retrying.');
		} finally {
			$this->db->db_debug = $debug;
		}
	}

	private function cambodiaNow(){
		return new DateTimeImmutable('now', new DateTimeZone('Asia/Phnom_Penh'));
	}

	private function positiveId($value){
		return is_scalar($value) && ctype_digit((string) $value)
			&& (int) $value > 0 && (int) $value <= 2147483647;
	}

	private function lockedVisit($iopNo, $patientNo){
		$query = $this->db->query(
			"SELECT id, IO_ID, patient_no, room_id, nStatus, discharge_datetime
			 FROM patient_details_iop
			 WHERE IO_ID = ? AND patient_type = 'IPD' AND InActive = 0 FOR UPDATE",
			array($iopNo)
		);
		if (!$query || $query->num_rows() !== 1) return NULL;
		$visit = $query->row();
		return (string) $visit->patient_no === $patientNo && (string) $visit->IO_ID === $iopNo ? $visit : NULL;
	}

	private function lockedBed($bedId){
		$query = $this->db->query(
			"SELECT B.room_bed_id, B.room_master_id, B.bed_name, B.nStatus, B.patient_no, B.InActive,
			        R.category_id, R.room_name, R.InActive AS room_inactive,
			        C.InActive AS category_inactive
			 FROM room_beds B
			 LEFT JOIN room_master R ON R.room_master_id = B.room_master_id
			 LEFT JOIN room_category C ON C.category_id = R.category_id
			 WHERE B.room_bed_id = ? FOR UPDATE", array($bedId)
		);
		return $query && $query->num_rows() === 1 ? $query->row() : NULL;
	}

	private function activeAdmissionForBed($bedId, $exceptId = NULL){
		$sql = "SELECT id FROM patient_details_iop WHERE patient_type = 'IPD' AND InActive = 0
		        AND nStatus = 'Pending' AND room_id = ?";
		$args = array($bedId);
		if ($exceptId !== NULL) {
			$sql .= ' AND id <> ?';
			$args[] = $exceptId;
		}
		// A locking read sees the latest committed rows under InnoDB.
		$query = $this->db->query($sql.' FOR UPDATE', $args);
		return !$query || $query->num_rows() > 0;
	}

	// Reject legacy double assignments rather than releasing unrelated beds.
	private function soleOwnedBed($iopNo, $bedId){
		$query = $this->db->query(
			"SELECT room_bed_id FROM room_beds WHERE patient_no = ? FOR UPDATE", array($iopNo)
		);
		return $query && $query->num_rows() === 1 && (int) $query->row()->room_bed_id === (int) $bedId;
	}

	private function vacantBed($bed){
		return $bed && (string) $bed->InActive === '0'
			&& $bed->room_inactive !== NULL && (string) $bed->room_inactive === '0'
			&& $bed->category_inactive !== NULL && (string) $bed->category_inactive === '0'
			&& $bed->nStatus === 'Vacant' && (string) $bed->patient_no === ''
			&& !$this->activeAdmissionForBed($bed->room_bed_id);
	}

	private function claimBed($bedId, $iopNo){
		$this->db->where(array('room_bed_id' => $bedId, 'nStatus' => 'Vacant', 'patient_no' => '', 'InActive' => 0));
		return $this->db->update('room_beds', array('nStatus' => 'Occupied', 'patient_no' => $iopNo))
			&& $this->db->affected_rows() === 1;
	}

	private function releaseBed($bedId, $iopNo){
		$this->db->where(array('room_bed_id' => $bedId, 'nStatus' => 'Occupied', 'patient_no' => $iopNo));
		return $this->db->update('room_beds', array('nStatus' => 'Vacant', 'patient_no' => ''))
			&& $this->db->affected_rows() === 1;
	}

	private function recordBedHistory($iopNo, $bed, $reason, DateTimeImmutable $now){
		return $this->db->insert('iop_room_transfer', array(
			'iop_id' => $iopNo,
			'dDate' => $now->format('Y-m-d'),
			'dDateTime' => $now->format('Y-m-d H:i:s'),
			'room_category_id' => $bed->category_id,
			'room_master_id' => $bed->room_master_id,
			'bed_id' => $bed->room_bed_id,
			'reason' => $reason,
			'cPreparedBy' => $this->session->userdata('user_id'),
			'InActive' => 0
		));
	}

	public function saveAdmission(){
		$bedId = $this->input->post('bed_no');
		$iopNo = $this->input->post('iopNo');
		$patientNo = $this->input->post('patient_no');
		$nextNo = $this->input->post('iopNo2');
		if (!$this->positiveId($bedId) || !is_string($iopNo) || $iopNo === ''
			|| !is_string($patientNo) || $patientNo === '' || !is_scalar($nextNo) || (string) $nextNo === '') {
			return $this->bedResult(FALSE, 'Please select a valid bed and patient.');
		}
		return $this->bedTransaction(function() use ($bedId, $iopNo, $patientNo, $nextNo){
			// Serialize existing IPD number allocation and reject stale registration forms.
			$sequence = $this->db->query("SELECT option_id FROM system_option WHERE cCode = 'INPATIENTNO' AND InActive = 0 FOR UPDATE");
			if (!$sequence || $sequence->num_rows() !== 1) {
				return $this->bedResult(FALSE, 'IPD number configuration is unavailable. Please contact the administrator.');
			}
			$bed = $this->lockedBed($bedId);
			if (!$this->vacantBed($bed)) {
				return $this->bedResult(FALSE, 'The selected bed is no longer available. Please choose another bed.');
			}
			$duplicate = $this->db->query(
				"SELECT id FROM patient_details_iop WHERE IO_ID = ?
				 OR (patient_no = ? AND patient_type = 'IPD' AND nStatus = 'Pending' AND InActive = 0) FOR UPDATE",
				array($iopNo, $patientNo)
			);
			if (!$duplicate || $duplicate->num_rows() > 0) {
				return $this->bedResult(FALSE, 'The patient is already admitted or the IPD number has changed. Reload the admission form.');
			}
			$oldAssignment = $this->db->query("SELECT room_bed_id FROM room_beds WHERE patient_no = ? FOR UPDATE", array($iopNo));
			if (!$oldAssignment || $oldAssignment->num_rows() !== 0) {
				return $this->bedResult(FALSE, 'This IPD number already has a bed assignment. Ask the administrator to review it.');
			}
			$now = $this->cambodiaNow();
			$this->save($now);
			if (!$this->db->trans_status() || !$this->claimBed($bedId, $iopNo)
				|| !$this->recordBedHistory($iopNo, $bed, 'Patient Admitted', $now)) {
				return $this->bedResult(FALSE, 'Admission could not be saved. Please retry.');
			}
			$this->db->where('option_id', $sequence->row()->option_id);
			if (!$this->db->update('system_option', array('cValue' => $nextNo))) {
				return $this->bedResult(FALSE, 'Admission number could not be updated.');
			}
			return $this->bedResult(TRUE, 'IPD patient successfully admitted.');
		});
	}

	public function transferPatient($iopNo, $patientNo, $categoryId, $roomId, $newBedId, $expectedBedId, $reason){
		if (!is_string($iopNo) || $iopNo === '' || !is_string($patientNo) || $patientNo === ''
			|| !$this->positiveId($categoryId) || !$this->positiveId($roomId) || !$this->positiveId($newBedId) || !$this->positiveId($expectedBedId)
			|| !is_string($reason) || trim($reason) === '') {
			return $this->bedResult(FALSE, 'Select a valid room and bed and enter a reason.');
		}
		return $this->bedTransaction(function() use ($iopNo, $patientNo, $categoryId, $roomId, $newBedId, $expectedBedId, $reason){
			$visit = $this->lockedVisit($iopNo, $patientNo);
			if (!$visit || $visit->nStatus !== 'Pending') {
				return $this->bedResult(FALSE, 'Only a currently admitted IPD patient can be transferred.');
			}
			$oldBedId = (int) $visit->room_id;
			if ($oldBedId !== (int) $expectedBedId) {
				return $this->bedResult(FALSE, 'The patient has already changed beds. Reload the transfer page.');
			}
			$newBedId = (int) $newBedId;
			if ($oldBedId === $newBedId) {
				return $this->bedResult(FALSE, 'The selected bed is already assigned to this patient.');
			}
			// Lock both beds in a consistent order.
			$ids = array($oldBedId, $newBedId);
			sort($ids, SORT_NUMERIC);
			$locked = array();
			foreach ($ids as $id) {
				$locked[$id] = $this->lockedBed($id);
			}
			$oldBed = $locked[$oldBedId];
			$newBed = $locked[$newBedId];
			if (!$oldBed || $oldBed->nStatus !== 'Occupied' || (string) $oldBed->patient_no !== $iopNo
				|| !$this->soleOwnedBed($iopNo, $oldBedId)
				|| $this->activeAdmissionForBed($oldBedId, $visit->id)) {
				return $this->bedResult(FALSE, 'The current bed assignment is inconsistent. Ask the administrator to review it before transferring.');
			}
			if (!$this->vacantBed($newBed)
				|| (int) $newBed->room_master_id !== (int) $roomId
				|| (int) $newBed->category_id !== (int) $categoryId) {
				return $this->bedResult(FALSE, 'The destination bed is unavailable or does not match the selected room. Refresh and try again.');
			}
			if (!$this->claimBed($newBedId, $iopNo) || !$this->releaseBed($oldBedId, $iopNo)) {
				return $this->bedResult(FALSE, 'Could not change the bed assignment. Please refresh.');
			}
			$this->db->where(array('id' => $visit->id, 'nStatus' => 'Pending', 'room_id' => $oldBedId));
			if (!$this->db->update('patient_details_iop', array('room_id' => $newBedId))
				|| $this->db->affected_rows() !== 1
				|| !$this->recordBedHistory($iopNo, $newBed, trim($reason), $this->cambodiaNow())) {
				return $this->bedResult(FALSE, 'The room transfer could not be recorded.');
			}
			return $this->bedResult(TRUE, 'Patient successfully transferred.');
		});
	}

	public function dischargePatient($iopNo, $patientNo){
		if (!is_string($iopNo) || $iopNo === '' || !is_string($patientNo) || $patientNo === '') {
			return $this->bedResult(FALSE, 'Invalid patient or admission number.');
		}
		return $this->bedTransaction(function() use ($iopNo, $patientNo){
			$visit = $this->lockedVisit($iopNo, $patientNo);
			if (!$visit || $visit->nStatus !== 'Pending') {
				return $this->bedResult(FALSE, 'This admission is not currently active. No discharge date was changed.');
			}
			$bed = $this->lockedBed($visit->room_id);
			if (!$bed || $bed->nStatus !== 'Occupied' || (string) $bed->patient_no !== $iopNo
				|| !$this->soleOwnedBed($iopNo, $visit->room_id)
				|| $this->activeAdmissionForBed($visit->room_id, $visit->id)) {
				return $this->bedResult(FALSE, 'The current bed assignment is inconsistent. Ask the administrator to review it before discharging.');
			}
			$this->db->where(array('id' => $visit->id, 'nStatus' => 'Pending'));
			if (!$this->db->update('patient_details_iop', array(
				'nStatus' => 'Discharged',
				'discharge_datetime' => $this->cambodiaNow()->format('Y-m-d H:i:s')
			)) || $this->db->affected_rows() !== 1
				|| !$this->releaseBed($visit->room_id, $iopNo)) {
				return $this->bedResult(FALSE, 'Could not discharge the patient. Please retry.');
			}
			return $this->bedResult(TRUE, 'IPD patient successfully discharged.');
		});
	}

	// All recorded rooms/beds remain searchable for historical admissions.
	public function enquiryRooms(){
		return $this->db->select('R.room_master_id, R.room_name, R.category_id, C.category_name')
			->join('room_category C', 'C.category_id = R.category_id', 'left')
			->order_by('C.category_name')->order_by('R.room_name')->get('room_master R')->result();
	}

	public function enquiryCategories(){
		return $this->db->order_by('category_name')->get('room_category')->result();
	}

	public function enquiryBeds(){
		return $this->db->select('B.room_bed_id, B.bed_name, R.room_master_id, R.room_name, R.category_id, C.category_name')
			->join('room_master R', 'R.room_master_id = B.room_master_id', 'left')
			->join('room_category C', 'C.category_id = R.category_id', 'left')
			->order_by('C.category_name')->order_by('R.room_name')->order_by('B.bed_name')->get('room_beds B')->result();
	}

	public function availableBeds(){
		return $this->db->query(
			"SELECT B.room_bed_id, B.bed_name, R.room_master_id, R.room_name, R.category_id, C.category_name
			 FROM room_beds B INNER JOIN room_master R ON R.room_master_id = B.room_master_id
			 INNER JOIN room_category C ON C.category_id = R.category_id
			 WHERE B.InActive = 0 AND R.InActive = 0 AND C.InActive = 0
			 AND B.nStatus = 'Vacant' AND B.patient_no = ''
			 AND NOT EXISTS (SELECT 1 FROM patient_details_iop A WHERE A.patient_type = 'IPD'
			     AND A.InActive = 0 AND A.nStatus = 'Pending' AND A.room_id = B.room_bed_id)
			 ORDER BY C.category_name, R.room_name, B.bed_name"
		)->result();
	}

	public function enquirySummary($today){
		$query = $this->db->query(
			"SELECT
			 SUM(CASE WHEN nStatus = 'Pending' THEN 1 ELSE 0 END) AS admitted,
			 SUM(CASE WHEN date_visit = ? THEN 1 ELSE 0 END) AS admitted_today,
			 SUM(CASE WHEN nStatus = 'Discharged' AND discharge_datetime >= ?
			          AND discharge_datetime <= ? THEN 1 ELSE 0 END) AS discharged_today
			 FROM patient_details_iop WHERE patient_type = 'IPD' AND InActive = 0",
			array($today, $today.' 00:00:00', $today.' 23:59:59')
		);
		$row = $query->row();
		return array('admitted' => (int) $row->admitted, 'admitted_today' => (int) $row->admitted_today,
			'discharged_today' => (int) $row->discharged_today);
	}

	// One shared query for the result list and the pagination count.
	// Values are passed through Query Builder rather than interpolated SQL.
	private function applyEnquiryFilters(array $filters){
		$filters = array_merge(array(
			'search' => '',
			'cFrom' => '',
			'cTo' => '',
			'department' => '',
			'doctor' => '',
			'status' => 'Pending',
			'date_field' => 'admission',
			'category' => '',
			'room' => '',
			'bed' => '',
			'sort' => 'latest'
		), $filters);

		$this->db->join("patient_personal_info B", "B.patient_no = A.patient_no", "left");
		$this->db->join("system_parameters C", "C.param_id = B.title", "left");
		$this->db->join("department D", "D.department_id = A.department_id", "left");
		$this->db->join("users E", "E.user_id = A.doctor_id", "left");
		$this->db->join("system_parameters F", "F.param_id = E.title", "left");
		$this->db->join("room_beds G", "G.room_bed_id = A.room_id", "left");
		$this->db->join("room_master H", "H.room_master_id = G.room_master_id", "left");
		$this->db->where('A.patient_type', 'IPD');
		$this->db->where('A.InActive', 0);

		$dischargeDate = $filters['date_field'] === 'discharge';
		if ($dischargeDate) {
			$this->db->where('A.discharge_datetime IS NOT NULL', NULL, FALSE);
			$this->db->where('A.nStatus', 'Discharged');
		}
		$dateColumn = $dischargeDate ? 'A.discharge_datetime' : 'A.date_visit';
		if ($filters['cFrom'] !== '') {
			$this->db->where($dateColumn.' >=', $filters['cFrom'].($dischargeDate ? ' 00:00:00' : ''));
		}
		if ($filters['cTo'] !== '') {
			$this->db->where($dateColumn.' <=', $filters['cTo'].($dischargeDate ? ' 23:59:59' : ''));
		}
		if ($filters['category'] !== '') {
			$this->db->where('H.category_id', $filters['category']);
		}
		if ($filters['room'] !== '') {
			$this->db->where('G.room_master_id', $filters['room']);
		}
		if ($filters['bed'] !== '') {
			$this->db->where('A.room_id', $filters['bed']);
		}
		if ($filters['department'] !== '') {
			$this->db->where('A.department_id', $filters['department']);
		}
		if ($filters['doctor'] !== '') {
			$this->db->where('A.doctor_id', $filters['doctor']);
		}
		if (in_array($filters['status'], array('Pending', 'Discharged'), TRUE)) {
			$this->db->where('A.nStatus', $filters['status']);
		}

		// Every word must match at least one field, allowing full names
		// in either order as well as partial names and patient/IPD numbers.
		$words = preg_split('/\s+/', trim($filters['search']), -1, PREG_SPLIT_NO_EMPTY);
		foreach ($words as $word) {
			$this->db->group_start();
			$this->db->like('A.IO_ID', $word);
			$this->db->or_like('A.patient_no', $word);
			$this->db->or_like('B.firstname', $word);
			$this->db->or_like('B.middlename', $word);
			$this->db->or_like('B.lastname', $word);
			$this->db->group_end();
		}
	}

	public function getAll($limit = 20, $offset = 0, array $filters = array()){
		$this->db->select("
			A.IO_ID,
			A.patient_no,
			CONCAT_WS(' ', NULLIF(C.cValue,''), NULLIF(B.firstname,''), NULLIF(B.middlename,''), NULLIF(B.lastname,'')) AS name,
			A.date_visit,
			A.time_visit,
			A.discharge_datetime,
			D.dept_name,
			CONCAT_WS(' ', NULLIF(F.cValue,''), NULLIF(E.firstname,''), NULLIF(E.middlename,''), NULLIF(E.lastname,'')) AS doctor,
			A.nStatus,
			G.bed_name,
			H.room_name
		", FALSE);
		$this->applyEnquiryFilters($filters);
		$sort = isset($filters['sort']) ? $filters['sort'] : 'latest';
		if ($sort === 'name') {
			$this->db->order_by('B.lastname', 'ASC');
			$this->db->order_by('B.firstname', 'ASC');
			$this->db->order_by('B.middlename', 'ASC');
		}
		$direction = $sort === 'oldest' ? 'ASC' : 'DESC';
		$this->db->order_by('A.date_visit', $direction);
		$this->db->order_by('A.time_visit', $direction);
		$this->db->order_by('A.IO_ID', $direction);
		$query = $this->db->get("patient_details_iop A", (int) $limit, (int) $offset);
		return $query->result();
	}

	public function count_all(array $filters = array()){
		$this->applyEnquiryFilters($filters);
		return $this->db->count_all_results("patient_details_iop A");
	}

	public function getIPDPatient($iop_no, $patientNo = NULL){
		$this->db->select("
				A.IO_ID,
				A.patient_no,
				A.date_visit,
				A.time_visit,
				A.room_id,
				concat(D.cValue,' ',B.firstname,' ',B.lastname) as ref_doctor,
				concat(E.cValue,' ',C.firstname,' ',C.lastname) as con_doctor,
				F.dept_name,
				A.pulse_rate,
				A.temperature,
				A.height,
				A.bp,
				A.respiration,
				A.weight,
				A.sao2,
				A.allergies,
				A.warnings,
				A.social_history,
				A.family_history,
				A.personal_history,
				A.past_medical_history,
				A.nStatus,
				G.bed_name,
				H.room_name
		",false);
		$this->db->where("A.IO_ID",$iop_no);
		if ($patientNo !== NULL) {
			$this->db->where("A.patient_no", $patientNo);
			$this->db->where("A.patient_type", "IPD");
			$this->db->where("A.InActive", 0);
		}
		$this->db->join("users B","B.user_id = A.refferal_doctor","left outer");
		$this->db->join("users C","C.user_id = A.doctor_id","left outer");
		$this->db->join("system_parameters D","D.param_id = B.title","left outer");
		$this->db->join("system_parameters E","E.param_id = C.title","left outer");
		$this->db->join("department F","F.department_id = A.department_id","left outer");
		$this->db->join("room_beds G","G.room_bed_id = A.room_id","left outer");
		$this->db->join("room_master H","H.room_master_id = G.room_master_id","left outer");
		$query = $this->db->get("patient_details_iop A");
		return $query->row();
	}
	
	public function diagnosisList(){
		$this->db->order_by("diagnosis_name","ASC");
		$query = $this->db->get_where("diagnosis", array("InActive"=>'0'));	
		return $query->result();
	}
	
	public function patientDiagnosis($iop_no){
		$this->db->select("A.iop_diag_id,B.diagnosis_name, A.remarks,A.dDate");
		$this->db->order_by("A.iop_diag_id","DESC");
		$this->db->where(array(
			'A.iop_id'		=>		$iop_no,
			'A.InActive'	=>		0
		));
		$this->db->join("diagnosis B","B.diagnosis_id = A.diagnosis_id","left outer");
		$query = $this->db->get("iop_diagnosis A");	
		return $query->result();	
	}
	
	public function save_progress_note(){
		$this->data = array(
			'iop_id'	=>		$this->input->post('opd_no'),
			'dDate'		=>		$this->input->post('dDate'),
			'dDateTime'	=>		$this->input->post('dDate')." ".$this->input->post('cTime'),
			'progress'	=>		$this->input->post('progress'),
			'treatment'	=>		$this->input->post('treatment'),
			'remarks'		=>		$this->input->post('remarks'),
			'cPreparedBy'	=>		$this->session->userdata('user_id'),
			'InActive'		=>		0
		);	
		$query = $this->db->insert('iop_progress_note',$this->data);
	
	}
	
	public function getIntake($iop_no){
		$this->db->order_by("dDateTime","DESC");
		$query = $this->db->get_where("iop_intake_record",array(
			'iop_id'	=>	$iop_no,
			'InActive'	=>	0
		));
		return $query->result();
	}
	
	public function getOutput($iop_no){
		$this->db->order_by("dDateTime","DESC");
		$query = $this->db->get_where("iop_output_record",array(
			'iop_id'	=>	$iop_no,
			'InActive'	=>	0
		));
		return $query->result();
	}
	
	public function room_transfer($iop_no){
		$this->db->select("
			A.transfer_id,
			D.category_name,
			C.room_name,
			B.bed_name,
			A.dDateTime,
			E.floor_name,
			A.reason,
			A.cPreparedBy
		");
		$this->db->order_by("transfer_id","DESC");
		$this->db->join("room_beds B","B.room_bed_id = A.bed_id","left outer");
		$this->db->join("room_master C","C.room_master_id = A.room_master_id","left outer");
		$this->db->join("room_category D","D.category_id = A.room_category_id","left outer");
		$this->db->join("floor E","E.floor_id = C.floor","left outer");
		$query = $this->db->get_where("iop_room_transfer A",array(
			'A.iop_id'	=>		$iop_no,
			'A.InActive'	=>		0
		));	
		return $query->result();
	}
	
	public function savepatientRoom(){
		$this->data = array(
				'iop_id'				=>		$this->input->post('iopNo'),
				'dDate'					=>		date("Y-m-d"),
				'dDateTime'				=>		date("Y-m-d h:i:s A"),
				'room_category_id'		=>		$this->input->post('roomType'),
				'room_master_id'		=>		$this->input->post('room_idfor'),
				'bed_id'				=>		$this->input->post('bed_no'),
				'reason'				=>		'Patient Admitted',
				'cPreparedBy'			=>		$this->session->userdata('user_id'),
				'InActive'				=>		0
			);
			$this->db->insert('iop_room_transfer',$this->data);
	}
    
    public function getAll_search($limit = 10, $offset = 0){
        $this->db->select("
            A.patient_no,
            concat(B.cValue,' ',A.firstname,' ',A.middlename,' ',A.lastname) as 'name',
            C.cValue as 'gender',
            D.cValue as 'civil_status',
            A.age,
            A.date_entry
        ",false);
        $where = "(
                A.lastname like '%".$this->input->post('search')."%' or 
                A.firstname like '%".$this->input->post('search')."%' or 
                A.patient_no like '%".$this->input->post('search')."%'
                ) 
                and A.InActive = 0";
        $this->db->where($where);
        $this->db->order_by('lastname','asc');
        $this->db->join("system_parameters B","B.param_id = A.title","left outer");
        $this->db->join("system_parameters C","C.param_id = A.gender","left outer");
        $this->db->join("system_parameters D","D.param_id = A.civil_status","left outer");
        $query = $this->db->get("patient_personal_info A", $limit, $offset);
        return $query->result();
    }
    
    public function count_all_search(){
        $this->db->select("
            A.patient_no,
            concat(B.cValue,' ',A.firstname,' ',A.middlename,' ',A.lastname) as 'name',
            C.cValue,
            D.cValue,
            A.age,
            A.date_entry
        ",false);
        $where = "(
                A.lastname like '%".$this->input->post('search')."%' or 
                A.firstname like '%".$this->input->post('search')."%' or 
                A.patient_no like '%".$this->input->post('search')."%'
                )           
                and A.InActive = 0";
        $this->db->where($where);
        $this->db->order_by('lastname','asc');
        $this->db->join("system_parameters B","B.param_id = A.title","left outer");
        $this->db->join("system_parameters C","C.param_id = A.gender","left outer");
        $this->db->join("system_parameters D","D.param_id = A.civil_status","left outer");
        $query = $this->db->get("patient_personal_info A");
        return $query->num_rows();
    }
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
}