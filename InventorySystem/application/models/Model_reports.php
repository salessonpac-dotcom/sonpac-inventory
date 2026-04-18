<?php 

class Model_reports extends CI_Model
{
	public function __construct()
	{
		parent::__construct();
	}

	/*getting the total months*/
	private function months()
	{
		return array('01', '02', '03', '04', '05', '06', '07', '08', '09', '10', '11', '12');
	}

	/* getting the year of the orders */
	public function getOrderYear()
	{
		$sql = "SELECT * FROM `orders` WHERE paid_status = ?";
		$query = $this->db->query($sql, array(1));
		$result = $query->result_array();
		
		$return_data = array();
		foreach ($result as $k => $v) {
			$date = date('Y', $v['date_time']);
			$return_data[] = $date;
		}

		$return_data = array_unique($return_data);
		
		// Always include current year
		$current_year = date('Y');
		if(!in_array($current_year, $return_data)) {
			$return_data[] = $current_year;
		}
		
		// Sort years in descending order (newest first)
		rsort($return_data);

		return $return_data;
	}

	public function getOrderCustomers()
	{
		$sql = "SELECT DISTINCT customer_name, customer_phone FROM `orders` ORDER BY customer_name ASC";
		$query = $this->db->query($sql);
		return $query->result_array();
	}

	public function getCustomerOrders($customer_name = null, $customer_phone = null)
	{
		if(!$customer_name) {
			return array();
		}

		if($customer_phone !== null && $customer_phone !== '') {
			$sql = "SELECT * FROM `orders` WHERE customer_name = ? AND customer_phone = ? ORDER BY date_time DESC";
			$query = $this->db->query($sql, array($customer_name, $customer_phone));
		}
		else {
			$sql = "SELECT * FROM `orders` WHERE customer_name = ? ORDER BY date_time DESC";
			$query = $this->db->query($sql, array($customer_name));
		}

		return $query->result_array();
	}

	public function getAllCustomerOrders($year = null, $exact_date = null, $date_from = null, $date_to = null)
	{
		$sql = "SELECT * FROM `orders` WHERE 1=1";
		$params = array();

		if(!empty($date_from) && !empty($date_to)) {
			$sql .= " AND FROM_UNIXTIME(date_time, '%Y-%m-%d') BETWEEN ? AND ?";
			$params[] = $date_from;
			$params[] = $date_to;
		}
		else if(!empty($exact_date)) {
			$sql .= " AND FROM_UNIXTIME(date_time, '%Y-%m-%d') = ?";
			$params[] = $exact_date;
		}
		else if(!empty($year)) {
			$sql .= " AND FROM_UNIXTIME(date_time, '%Y') = ?";
			$params[] = (string) $year;
		}

		$sql .= " ORDER BY customer_name ASC, customer_phone ASC, date_time DESC";
		$query = $this->db->query($sql, $params);
		return $query->result_array();
	}

	public function getMonthlyPaidSales($year, $month)
	{
		$year = (string) ((int) $year);
		$month = str_pad((string) ((int) $month), 2, '0', STR_PAD_LEFT);

		$sql = "SELECT COUNT(id) AS total_orders, COALESCE(SUM(net_amount), 0) AS total_sales
			FROM `orders`
			WHERE paid_status = 1
			AND FROM_UNIXTIME(date_time, '%Y') = ?
			AND FROM_UNIXTIME(date_time, '%m') = ?";

		$query = $this->db->query($sql, array($year, $month));
		return $query->row_array();
	}

	// getting the order reports based on the year and moths
	public function getOrderData($year)
	{	
		if($year) {
			$months = $this->months();
			
			$sql = "SELECT * FROM `orders` WHERE paid_status = ?";
			$query = $this->db->query($sql, array(1));
			$result = $query->result_array();

			$final_data = array();
			foreach ($months as $month_k => $month_y) {
				$get_mon_year = $year.'-'.$month_y;	

				$final_data[$get_mon_year][] = '';
				foreach ($result as $k => $v) {
					$month_year = date('Y-m', $v['date_time']);

					if($get_mon_year == $month_year) {
						$final_data[$get_mon_year][] = $v;
					}
				}
			}	

			return $final_data;
		}
	}

	public function getAllCustomerSummary($year = null)
	{
		$params = array();
		if(!empty($year)) {
			$sql = "SELECT customer_name, customer_phone,
						COUNT(id) AS total_orders,
						COALESCE(SUM(CASE WHEN paid_status = 1 THEN net_amount ELSE 0 END), 0) AS total_paid,
						COALESCE(SUM(net_amount), 0) AS total_amount,
						SUM(CASE WHEN paid_status = 1 THEN 1 ELSE 0 END) AS paid_orders,
						SUM(CASE WHEN paid_status != 1 THEN 1 ELSE 0 END) AS unpaid_orders,
						MAX(date_time) AS last_order_date
					FROM orders
					WHERE FROM_UNIXTIME(date_time, '%Y') = ?
					GROUP BY customer_name, customer_phone
					ORDER BY total_amount DESC";
			$params[] = $year;
		} else {
			$sql = "SELECT customer_name, customer_phone,
						COUNT(id) AS total_orders,
						COALESCE(SUM(CASE WHEN paid_status = 1 THEN net_amount ELSE 0 END), 0) AS total_paid,
						COALESCE(SUM(net_amount), 0) AS total_amount,
						SUM(CASE WHEN paid_status = 1 THEN 1 ELSE 0 END) AS paid_orders,
						SUM(CASE WHEN paid_status != 1 THEN 1 ELSE 0 END) AS unpaid_orders,
						MAX(date_time) AS last_order_date
					FROM orders
					GROUP BY customer_name, customer_phone
					ORDER BY total_amount DESC";
		}
		$query = $this->db->query($sql, $params);
		return $query->result_array();
	}

	public function getGroupSales($year = null, $group_id = null, $month = null, $exact_date = null)
	{
		if(!$year || !$group_id) {
			return array();
		}

		$sql = "SELECT u.id AS user_id, u.username, CONCAT(u.firstname, ' ', u.lastname) AS name, COUNT(o.id) AS order_count, COALESCE(SUM(o.net_amount), 0) AS total_sales 
			FROM `orders` o 
			INNER JOIN `user_group` ug ON ug.user_id = o.user_id 
			INNER JOIN `users` u ON u.id = o.user_id 
			WHERE ug.group_id = ?";

		$params = array($group_id);

		if(!empty($exact_date)) {
			$sql .= " AND FROM_UNIXTIME(o.date_time, '%Y-%m-%d') = ?";
			$params[] = $exact_date;
		}
		else {
			$sql .= " AND FROM_UNIXTIME(o.date_time, '%Y') = ?";
			$params[] = $year;

			if(!empty($month)) {
				$sql .= " AND FROM_UNIXTIME(o.date_time, '%m') = ?";
				$params[] = str_pad((string) ((int) $month), 2, '0', STR_PAD_LEFT);
			}
		}

		$sql .= " GROUP BY u.id ORDER BY total_sales DESC";

		$query = $this->db->query($sql, $params);
		return $query->result_array();
	}

	public function getStaffSalesOrders($user_id, $year = null, $exact_date = null)
	{
		$user_id = (int) $user_id;
		if($user_id <= 0) {
			return array('staff' => null, 'orders' => array());
		}

		$staff_sql = "SELECT id, username, firstname, lastname FROM `users` WHERE id = ? LIMIT 1";
		$staff_query = $this->db->query($staff_sql, array($user_id));
		$staff = $staff_query->row_array();
		if(!is_array($staff)) {
			return array('staff' => null, 'orders' => array());
		}

		$order_sql = "SELECT id, bill_no, customer_name, customer_phone, customer_address, date_time, net_amount, paid_status
			FROM `orders`
			WHERE user_id = ?";
		$params = array($user_id);

		if(!empty($exact_date)) {
			$order_sql .= " AND FROM_UNIXTIME(date_time, '%Y-%m-%d') = ?";
			$params[] = $exact_date;
		}
		else if(!empty($year)) {
			$order_sql .= " AND FROM_UNIXTIME(date_time, '%Y') = ?";
			$params[] = (string) ((int) $year);
		}

		$order_sql .= " ORDER BY date_time DESC, id DESC";
		$order_query = $this->db->query($order_sql, $params);
		$orders = $order_query->result_array();
		if(empty($orders)) {
			return array('staff' => $staff, 'orders' => array());
		}

		$order_ids = array();
		foreach($orders as $order) {
			$order_ids[] = (int) $order['id'];
		}

		$placeholders = implode(',', array_fill(0, count($order_ids), '?'));
		$item_sql = "SELECT oi.order_id, oi.product_id, oi.qty, oi.rate, oi.amount, p.name AS product_name, p.sku AS product_sku, p.units AS product_units
			FROM `orders_item` oi
			LEFT JOIN `products` p ON p.id = oi.product_id
			WHERE oi.order_id IN (".$placeholders.")
			ORDER BY oi.order_id DESC, oi.id ASC";
		$item_query = $this->db->query($item_sql, $order_ids);
		$items = $item_query->result_array();

		$items_by_order = array();
		foreach($items as $item) {
			$order_id = (int) $item['order_id'];
			if(!isset($items_by_order[$order_id])) {
				$items_by_order[$order_id] = array();
			}

			$items_by_order[$order_id][] = array(
				'product_name' => $item['product_name'],
				'product_sku' => $item['product_sku'],
				'product_units' => $item['product_units'],
				'qty' => $item['qty'],
				'rate' => $item['rate'],
				'amount' => $item['amount'],
			);
		}

		foreach($orders as $index => $order) {
			$current_order_id = (int) $order['id'];
			$orders[$index]['items'] = isset($items_by_order[$current_order_id]) ? $items_by_order[$current_order_id] : array();
		}

		return array('staff' => $staff, 'orders' => $orders);
	}
}