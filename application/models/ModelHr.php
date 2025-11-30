<?php
defined('BASEPATH') or exit('No direct script access allowed');

class ModelHr extends CI_Model
{
	function __construct()
	{
		parent::__construct();
		$this->db_oriskin = $this->load->database('oriskin', true);
	}

	public function getShift()
	{
		$query = "SELECT * FROM msshift";
		return $this->db_oriskin->query($query)->result_array();
	}

	public function createShift($data)
	{
		$this->db_oriskin->insert('msshift', $data);
		return $this->db_oriskin->affected_rows() > 0;
	}

	public function createLeaveType($data)
	{
		$this->db_oriskin->insert('msleavetype', $data);
		return $this->db_oriskin->affected_rows() > 0;
	}

	public function createAllowanceType($data)
	{
		$this->db_oriskin->insert('msallowancetype', $data);
		return $this->db_oriskin->affected_rows() > 0;
	}


	public function createDeductionType($data)
	{
		$this->db_oriskin->insert('msdeductiontype', $data);
		return $this->db_oriskin->affected_rows() > 0;
	}


	public function updateShiftMaster($id, $data)
	{
		$this->db_oriskin->where('id', $id);
		$this->db_oriskin->update('msshift', $data);
		return $this->db_oriskin->affected_rows() > 0;
	}

	public function updateLeaveTypeMaster($id, $data)
	{
		$this->db_oriskin->where('id', $id);
		$this->db_oriskin->update('msleavetype', $data);
		return $this->db_oriskin->affected_rows() > 0;
	}

	public function updateAllowanceType($id, $data)
	{
		$this->db_oriskin->where('id', $id);
		$this->db_oriskin->update('msallowancetype', $data);
		return $this->db_oriskin->affected_rows() > 0;
	}

	public function updateDeductionType($id, $data)
	{
		$this->db_oriskin->where('id', $id);
		$this->db_oriskin->update('msdeductiontype', $data);
		return $this->db_oriskin->affected_rows() > 0;
	}


	public function getDetailShift($id)
	{
		return $this->db_oriskin->get_where('msshift', ['id' => $id])->row_array();
	}

	public function getDetailAllowanceType($id)
	{
		return $this->db_oriskin->get_where('msallowancetype', ['id' => $id])->row_array();
	}

	public function getDetailLeaveType($id)
	{
		return $this->db_oriskin->get_where('msleavetype', ['id' => $id])->row_array();
	}

	public function getDetailDeductionType($id)
	{
		return $this->db_oriskin->get_where('msdeductiontype', ['id' => $id])->row_array();
	}

	public function searchEmployee($search)
	{
		$userid = $this->session->userdata('userid');
		$this->db_oriskin->select('a.*, b.jobid, c.name as jobname, b.locationid');
		$this->db_oriskin->from('msemployee a');
		$this->db_oriskin->join('msemployeedetail b', 'a.id = b.employeeid', 'inner');
		$this->db_oriskin->join('msjob c', 'b.jobid = c.id', 'inner');
		$this->db_oriskin->where('a.isactive', 1);

		$this->db_oriskin->where("b.locationid IN (
        SELECT locationid 
        FROM msuser_location_access 
        WHERE userid = " . $this->db_oriskin->escape($userid) . " AND isactive = 1
    )", NULL, FALSE);

		// filter berdasarkan search
		$this->db_oriskin->where("(
        a.name LIKE '%" . $this->db_oriskin->escape_like_str($search) . "%'
        OR a.cellphonenumber LIKE '%" . $this->db_oriskin->escape_like_str($search) . "%' 
        OR a.nip LIKE '%" . $this->db_oriskin->escape_like_str($search) . "%'
    )", NULL, FALSE);

		$this->db_oriskin->order_by('a.nip', 'ASC');
		$this->db_oriskin->limit(50);

		return $this->db_oriskin->get()->result();
	}



	public function addLeavePermission($data)
	{
		$this->db_oriskin->insert('leavepermission', $data);
		return $this->db_oriskin->affected_rows() > 0;
	}

	public function updateStatusLeavePermission($id, $data)
	{
		$this->db_oriskin->where('id', $id);
		$this->db_oriskin->update('leavepermission', $data);
		return $this->db_oriskin->affected_rows() > 0;
	}


	public function get_all_consultations()
	{
		$this->db_oriskin->select('
			formconsultationresult.*, 
			mscustomer.firstname AS customer_firstname, 
			mscustomer.lastname AS customer_lastname, 
			msemployee.name AS employee_name
		')
			->from('formconsultationresult')
			->join('mscustomer', 'mscustomer.id = formconsultationresult.customerid', 'left')
			->join('msemployeedetail', 'msemployeedetail.employeeid = formconsultationresult.consulted_employee_id', 'left')
			->join('msemployee', 'msemployee.id = formconsultationresult.consulted_employee_id', 'left');

		$query = $this->db_oriskin->get();

		return $query->result_array();
	}

	public function get_by_period($selected_period)
	{
		$this->db_oriskin->select('
			employeeallowancemonthly.*, 
			msemployee.name AS employee_name,
			mscompany.companyname, 
			msallowancetype.allowance_name,
			mslocation.name AS location_name
		');
		$this->db_oriskin->from('employeeallowancemonthly');
		$this->db_oriskin->join('msemployee', 'msemployee.id = employeeallowancemonthly.employeeid', 'left');
		$this->db_oriskin->join('mscompany', 'mscompany.id = msemployee.companyid', 'left');
		$this->db_oriskin->join('msallowancetype', 'msallowancetype.id = employeeallowancemonthly.allowancetypeid', 'left');
		$this->db_oriskin->join('msemployeedetail', 'msemployeedetail.employeeid = msemployee.id', 'left');
		$this->db_oriskin->join('mslocation', 'mslocation.id = msemployeedetail.locationid', 'left');
		$this->db_oriskin->where('employeeallowancemonthly.period', $selected_period);

		$query = $this->db_oriskin->get();
		return $query->result_array();
	}

	public function get_by_period_deduction($period = null)
	{
		$this->db_oriskin->select('
			employeedeductionmonthly.*,
			msemployee.name AS employee_name,
			mscompany.companyname, 
			mssalarydeductiontype.deduction_name,
			mslocation.name AS location_name
		');
		$this->db_oriskin->from('employeedeductionmonthly');
		$this->db_oriskin->join('msemployee', 'msemployee.id = employeedeductionmonthly.employeeid', 'left');
		$this->db_oriskin->join('mscompany', 'mscompany.id = msemployee.companyid', 'left');
		$this->db_oriskin->join('mssalarydeductiontype', 'mssalarydeductiontype.id = employeedeductionmonthly.deductiontypeid', 'left');
		$this->db_oriskin->join('msemployeedetail', 'msemployeedetail.employeeid = msemployee.id', 'left');
		$this->db_oriskin->join('mslocation', 'mslocation.id = msemployeedetail.locationid', 'left');
		$this->db_oriskin->where('employeedeductionmonthly.period', $period);

		if (!empty($period)) {
			// Gunakan LIKE supaya cocok bulan dan tahun
			$this->db_oriskin->like('employeedeductionmonthly.period', $period, 'after');
			// artinya WHERE period LIKE '2025-07%'
		}

		$query = $this->db_oriskin->get();
		if ($query === false) {
			$error = $this->db_oriskin->error(); // Ambil error database
			log_message('error', 'DB Error: ' . print_r($error, true));
			return false; // atau handle error sesuai kebutuhan
		}

		return $query->result_array();
	}

	public function get_all_allowance($period = null)
	{
		$this->db_oriskin->select('
			employeeallowancemonthly.*, 
			msemployee.name AS employee_name, 
			msallowancetype.allowance_name AS allowance_type
		')
			->from('employeeallowancemonthly')
			->join('msemployee', 'msemployee.id = employeeallowancemonthly.employeeid', 'left')
			->join('msallowancetype', 'msallowancetype.id = employeeallowancemonthly.allowancetypeid', 'left');

		if (!empty($period)) {
			// Gunakan LIKE supaya cocok bulan dan tahun
			$this->db_oriskin->like('employeeallowancemonthly.period', $period, 'after');
			// artinya WHERE period LIKE '2025-07%'
		}

		$query = $this->db_oriskin->get();
		return $query->result_array();
	}

	public function get_allowance_detail($id)
	{
		if (empty($id))
			return null;

		$this->db_oriskin->select('
            employeeallowancemonthly.*, 
            msemployee.name AS employee_name, 
            msallowancetype.allowance_name AS allowance_type
        ')
			->from('employeeallowancemonthly')
			->join('msemployee', 'msemployee.id = employeeallowancemonthly.employeeid', 'left')
			->join('msallowancetype', 'msallowancetype.id = employeeallowancemonthly.allowancetypeid', 'left')
			->where('employeeallowancemonthly.id', $id);

		$query = $this->db_oriskin->get();
		return $query->row_array();
	}

	public function get_deduction_detail($id)
	{
		if (empty($id))
			return null;

		$this->db_oriskin->select('
            employeedeductionmonthly.*, 
            msemployee.name AS employee_name, 
            mssalarydeductiontype.deduction_name AS deduction_type
        ')
			->from('employeedeductionmonthly')
			->join('msemployee', 'msemployee.id = employeedeductionmonthly.employeeid', 'left')
			->join('mssalarydeductiontype', 'mssalarydeductiontype.id = employeedeductionmonthly.deductiontypeid', 'left')
			->where('employeedeductionmonthly.id', $id);

		$query = $this->db_oriskin->get();
		return $query->row_array();
	}

	public function update_allowance($id, $data)
	{
		if (empty($id) || empty($data))
			return false;

		$this->db_oriskin->where('id', $id);
		return $this->db_oriskin->update('employeeallowancemonthly', $data);
	}

	public function update_deduction($id, $data)
	{
		if (empty($id) || empty($data))
			return false;

		$this->db_oriskin->where('id', $id);
		return $this->db_oriskin->update('employeedeductionmonthly', $data);
	}

	// Delete allowance by id
	public function delete_allowance($id)
	{
		if (empty($id))
			return false;

		$this->db_oriskin->where('id', $id);
		return $this->db_oriskin->delete('employeeallowancemonthly');
	}

	public function get_all_deduction($period = null)
	{
		$this->db_oriskin->select('
			employeedeductionmonthly.*, 
			msemployee.name AS employee_name, 
			mssalarydeductiontype.deduction_name AS deduction_type
		')
			->from('employeedeductionmonthly')
			->join('msemployee', 'msemployee.id = employeedeductionmonthly.employeeid', 'left')
			->join('mssalarydeductiontype', 'mssalarydeductiontype.id = employeedeductionmonthly.deductiontypeid', 'left');

		if (!empty($period)) {
			// Gunakan LIKE supaya cocok bulan dan tahun
			$this->db_oriskin->like('employeedeductionmonthly.period', $period, 'after');
			// artinya WHERE period LIKE '2025-07%'
		}

		$query = $this->db_oriskin->get();
		return $query->result_array();
	}

	// Update data employeeallowancemonthly berdasarkan id
	public function update_allowance_monthly($id, $data)
	{
		$this->db_oriskin->where('id', $id);
		return $this->db_oriskin->update('employeeallowancemonthly', $data);
	}

	// Ambil data employeeallowancemonthly berdasarkan id
	public function get_allowance_by_id($id)
	{
		return $this->db_oriskin->get_where('employeeallowancemonthly', ['id' => $id])->row_array();
	}

	public function count_all_allowance()
	{
		return $this->db_oriskin->count_all('employeeallowancemonthly');
	}

	public function get_all_allowance_by_emp_period($employeeid, $period)
	{
		return $this->db_oriskin->select('ea.id, ea.allowancetypeid, at.allowance_name as allowance_name, ea.amount, ea.datestart, ea.dateend')
			->from('employeeallowancemonthly ea')
			->join('msallowancetype at', 'at.id = ea.allowancetypeid', 'left')
			->where('ea.employeeid', $employeeid)
			->where('ea.period', $period)
			->order_by('ea.datestart', 'ASC')
			->get()
			->result();
	}

	public function get_all_deduction_by_emp_period($employeeid, $period)
	{
		return $this->db_oriskin->select('ed.id, ed.deductiontypeid, dt.deduction_name as deduction_name, ed.amount, ed.datestart, ed.dateend')
			->from('employeedeductionmonthly ed')
			->join('mssalarydeductiontype dt', 'dt.id = ed.deductiontypeid', 'left')
			->where('ed.employeeid', $employeeid)
			->where('ed.period', $period)
			->order_by('ed.datestart', 'ASC')
			->get()
			->result();
	}

	public function get_all_with_details($selected_period, $company_id = null)
	{
		$this->db_oriskin->select("
			e.id AS employee_id,
			e.name AS employee_name,
			ed.accountnumber AS account,
			ed.salary AS salary,
			c.id AS company_id,
			c.companyname AS company_name,
			j.id AS job_id,
			j.name AS job_name,
			eam.allowancetypeid,
			eam.amount AS allowance_amount,
			eam.period AS allowance_period,
			edm.deductiontypeid,
			edm.amount AS deduction_amount,
			edm.period AS deduction_period
		");

		$this->db_oriskin->from('msemployee e');
		$this->db_oriskin->join('mscompany c', 'e.companyid = c.id', 'left');
		$this->db_oriskin->join('msemployeedetail ed', 'e.id = ed.employeeid', 'left');
		$this->db_oriskin->join('msjob j', 'ed.jobid = j.id', 'left');
		$this->db_oriskin->join('employeeallowancemonthly eam', 'e.id = eam.employeeid', 'left');
		$this->db_oriskin->join('employeedeductionmonthly edm', 'e.id = edm.employeeid', 'left');

		$this->db_oriskin->group_start()
			->where('eam.period', $selected_period)
			->or_where('edm.period', $selected_period)
			->group_end();

		if (!empty($company_id)) {
			$this->db_oriskin->where('e.companyid', $company_id);
		}

		$query = $this->db_oriskin->get();
		if (!$query) {
			$error = $this->db_oriskin->error();
			log_message('error', 'DB Error: ' . print_r($error, true));
			return [];
		}
		return $query->result();
	}

	public function getListJob()
	{
		$query = "SELECT * FROM msjob";
		return $this->db_oriskin->query($query)->result_array();
	}
	

	public function getJobById($id)
	{
		$query = "SELECT * FROM msjob WHERE id = $id";
		return $this->db_oriskin->query($query)->row_array();
	}

	public function updateJob($id, $data)
	{
		$this->db_oriskin->where('id', $id);
		$this->db_oriskin->update('msjob', $data);
		return $this->db_oriskin->affected_rows() > 0;
	}

	public function createJob($data)
	{
		$this->db_oriskin->insert('msjob', $data);
		return $this->db_oriskin->affected_rows() > 0;
	}

	public function getListPublicHolidayCalender()
	{
		$query = "SELECT a.*, b.name as locationname FROM ms_calender_public_holiday a inner join mslocation b ON a.locationid = b.id";
		return $this->db_oriskin->query($query)->result_array();
	}

	public function getListPublicHolidayCalenderById($id)
	{
		$query = "SELECT a.*, b.name as locationname FROM ms_calender_public_holiday a INNER JOIN mslocation b ON a.locationid = b.id  WHERE a.id = $id";
		return $this->db_oriskin->query($query)->row_array();
	}

	public function updatePublicHolidayCalender($id, $data)
	{
		$this->db_oriskin->where('id', $id);
		$this->db_oriskin->update('ms_calender_public_holiday', $data);
		return $this->db_oriskin->affected_rows() > 0;
	}

	public function createPublicHolidayCalender($data)
	{
		$this->db_oriskin->insert('ms_calender_public_holiday', $data);
		return $this->db_oriskin->affected_rows() > 0;
	}


	public function checkAllowanceEmployee($employeeid, $allowanceid)
	{
		$this->db_oriskin->from('msallowance');
		$this->db_oriskin->where('allowancetypeid', $allowanceid);
		$this->db_oriskin->where('employeeid', $employeeid);
		$query = $this->db_oriskin->get();
		return $query->num_rows() > 0;
	}

	public function getAttandanceLogManual()
	{
		$query = "SELECT a.*, b.name as employeename FROM attendancelog_manual a INNER JOIN  msemployee b ON a.employeeid = b.id";
		return $this->db_oriskin->query($query)->result_array();
	}



	public function updateAttandanceLogManual($id, $data)
	{
		$this->db_oriskin->where('id', $id);
		$this->db_oriskin->update('attendancelog_manual', $data);
		return $this->db_oriskin->affected_rows() > 0;
	}

	public function createAttandanceLogManual($data)
	{
		$this->db_oriskin->insert('attendancelog_manual', $data);
		return $this->db_oriskin->affected_rows() > 0;
	}

	public function getAttandanceLogManualById($id)
	{
		$query = "SELECT a.*, b.name as employeename 
		FROM attendancelog_manual a INNER JOIN  msemployee b ON a.employeeid = b.id
		WHERE a.id = $id
		";
		return $this->db_oriskin->query($query)->row_array();
	}

}
