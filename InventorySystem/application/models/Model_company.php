<?php 

class Model_company extends CI_Model
{
	public function __construct()
	{
		parent::__construct();
	}

	public function hasOrderSlipStartColumn()
	{
		return $this->db->field_exists('order_slip_start', 'company');
	}

	public function ensureOrderSlipStartColumn()
	{
		if($this->hasOrderSlipStartColumn()) {
			return true;
		}

		// Best-effort schema update for existing installs.
		$alter_sql = "ALTER TABLE `company` ADD `order_slip_start` INT(11) NOT NULL DEFAULT 25000 AFTER `currency`";
		return $this->db->query($alter_sql);
	}

	public function getOrderSlipStartValue($company_id = 1)
	{
		$default_start = 25000;

		if(!$this->hasOrderSlipStartColumn()) {
			return $default_start;
		}

		$sql = "SELECT order_slip_start FROM `company` WHERE id = ?";
		$query = $this->db->query($sql, array((int)$company_id));
		$row = $query->row_array();

		if(!isset($row['order_slip_start'])) {
			return $default_start;
		}

		$value = (int) $row['order_slip_start'];
		return ($value > 0) ? $value : $default_start;
	}

	/* get the brand data */
	public function getCompanyData($id = null)
	{
		if($id) {
			$sql = "SELECT * FROM `company` WHERE id = ?";
			$query = $this->db->query($sql, array($id));
			$row = $query->row_array();

			if(is_array($row) && !isset($row['order_slip_start'])) {
				$row['order_slip_start'] = 25000;
			}

			return $row;
		}
	}

	public function update($data, $id)
	{
		if($data && $id) {
			$this->db->where('id', $id);
			$update = $this->db->update('company', $data);
			return ($update == true) ? true : false;
		}
	}


}