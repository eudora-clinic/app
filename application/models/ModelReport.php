<?php
defined('BASEPATH') or exit('No direct script access allowed');

class ModelReport extends CI_Model
{
	function __construct()
	{
		parent::__construct();
		$this->db_oriskin = $this->load->database('oriskin', true);
	}

	public function getReportRevenueByCustomer($period, $type)
	{
		$query = "Exec SpEudoraRevenueByCustomer ?, ?, ?";
		return $this->db_oriskin->query($query, [$period, 1, $type])->result_array();
	}

	public function getDetailStockOpnameAdjustment($locationid, $date)
	{
		$query = "Exec [spEudoraReportUsingIngredients] ?, ?, ?";
		return $this->db_oriskin->query($query, [$locationid, $date, 2])->result_array();
	}

	public function getStockOpnameList($dateStart, $dateEnd)
	{
		$this->db_oriskin->select('e.*,  ml.name as locationname');
		$this->db_oriskin->from('stock_opname e');
		$this->db_oriskin->join('mslocation ml', 'e.locationid = ml.id', 'inner');
		$this->db_oriskin->where('e.stockopnamedate >=', $dateStart);
		$this->db_oriskin->where('e.stockopnamedate <=', $dateEnd);
		// $this->db_oriskin->where('e.isactive', 1);

		return $this->db_oriskin->get()->result_array();
	}


	public function createStockOpname($data)
	{
		$this->db_oriskin->insert('stock_opname', $data);
		return $this->db_oriskin->affected_rows() > 0;
	}

	public function updateStockOpname($data, $id)
	{
		$this->db_oriskin->where('id', $id);
		$this->db_oriskin->update('stock_opname', $data);
		return $this->db_oriskin->affected_rows() > 0;
	}

	public function getDetailStockOpname($id)
	{
		$query = "SELECT a.*, b.name as locationname FROM stock_opname a inner join mslocation b ON a.locationid = b.id WHERE a.id = $id";
		return $this->db_oriskin->query($query)->row_array();
	}

	public function getStockOpnameDetail($id)
	{
		$query = "SELECT * FROM stock_opname_detail WHERE id = $id";
		return $this->db_oriskin->query($query)->row_array();
	}


	public function createStockOpnameAdjustment($data)
	{
		$this->db_oriskin->insert('stock_opname_detail', $data);
		return $this->db_oriskin->affected_rows() > 0;
	}

	public function updateStockOpnameAdjustment($data, $id)
	{
		$this->db_oriskin->where('id', $id);
		$this->db_oriskin->update('stock_opname_detail', $data);
		return $this->db_oriskin->affected_rows() > 0;
	}

	public function getReportTransactionByProduct($dateStart, $dateEnd, $locationid, $productid, $producttypeid)
	{

		if ($producttypeid == 1) {
			$this->db_oriskin->select('e.*,  ml.name as locationname, phdr.name as productname, msem.name as employeename, msc.firstname as customername, msc.cellphonenumber as cellphonenumber, dtl.qty as qty');
			$this->db_oriskin->from('slinvoicetreatmenthdr e');
			$this->db_oriskin->join('mslocation ml', 'e.locationid = ml.id', 'inner');
			$this->db_oriskin->join('slinvoicetreatmentdtl dtl', 'e.id = dtl.id', 'inner');
			$this->db_oriskin->join('mstreatment phdr', 'dtl.productid = phdr.id', 'inner');
			$this->db_oriskin->join('msemployee msem', 'e.salesid = msem.id', 'inner');
			$this->db_oriskin->join('mscustomer msc', 'e.customerid = msc.id', 'inner');
			$this->db_oriskin->where('e.invoicedate >=', $dateStart);
			$this->db_oriskin->where('e.invoicedate <=', $dateEnd);
			$this->db_oriskin->where('e.status !=', 3);
			$this->db_oriskin->where('e.locationid =', $locationid);
			$this->db_oriskin->where('phdr.id =', $productid);
		} elseif ($producttypeid == 2) {
			$this->db_oriskin->select('e.*,  ml.name as locationname, phdr.name as productname, msem.name as employeename, msc.firstname as customername, msc.cellphonenumber as cellphonenumber, dtl.totalmonth as qty');
			$this->db_oriskin->from('slinvoicemembershiphdr e');
			$this->db_oriskin->join('mslocation ml', 'e.locationsalesid = ml.id', 'inner');
			$this->db_oriskin->join('slinvoicemembershipdtl dtl', 'e.id = dtl.id', 'inner');
			$this->db_oriskin->join('msproductmembershiphdr phdr', 'dtl.productmembershiphdrid = phdr.id', 'inner');
			$this->db_oriskin->join('msemployee msem', 'e.salesid = msem.id', 'inner');
			$this->db_oriskin->join('mscustomer msc', 'e.customerid = msc.id', 'inner');
			$this->db_oriskin->where('e.invoicedate >=', $dateStart);
			$this->db_oriskin->where('e.invoicedate <=', $dateEnd);
			$this->db_oriskin->where('e.status !=', 3);
			$this->db_oriskin->where('e.locationsalesid =', $locationid);
			$this->db_oriskin->where('phdr.id =', $productid);
		} elseif ($producttypeid == 3) {
			$this->db_oriskin->select('e.*,  ml.name as locationname, phdr.name as productname, msem.name as employeename, msc.firstname as customername, msc.cellphonenumber as cellphonenumber, dtl.qty as qty');
			$this->db_oriskin->from('slinvoicehdr e');
			$this->db_oriskin->join('mslocation ml', 'e.locationid = ml.id', 'inner');
			$this->db_oriskin->join('slinvoicedtl dtl', 'e.id = dtl.id', 'inner');
			$this->db_oriskin->join('msproduct phdr', 'dtl.productid = phdr.id', 'inner');
			$this->db_oriskin->join('msemployee msem', 'e.salesid = msem.id', 'inner');
			$this->db_oriskin->join('mscustomer msc', 'e.customerid = msc.id', 'inner');
			$this->db_oriskin->where('e.invoicedate >=', $dateStart);
			$this->db_oriskin->where('e.invoicedate <=', $dateEnd);
			$this->db_oriskin->where('e.status !=', 3);
			$this->db_oriskin->where('e.locationid =', $locationid);
			$this->db_oriskin->where('phdr.id =', $productid);
		}

		return $this->db_oriskin->get()->result_array();
	}


	public function getReportCustomerDoingAndSpending($dateStart, $dateEnd)
	{
		$userid = $this->session->userdata('userid');
		$query = "Exec [SpEudoraReportCustomerDoingSpending] ?, ?, ?, ?";
		return $this->db_oriskin->query($query, [$dateStart, $dateEnd, $userid, 1])->result_array();
	}

	public function getReportCustomerDoingAndSpendingDetail($dateStart, $dateEnd)
	{
		$userid = $this->session->userdata('userid');
		$query = "Exec [SpEudoraReportCustomerDoingSpending] ?, ?, ?, ?";
		return $this->db_oriskin->query($query, [$dateStart, $dateEnd, $userid, 2])->result_array();
	}
}
