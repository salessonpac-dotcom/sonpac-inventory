<?php 

class Model_orders extends CI_Model
{
	protected $last_error = '';

	public function __construct()
	{
		parent::__construct();
	}

	public function getLastError()
	{
		return $this->last_error;
	}

	/* get the orders data */
	public function getOrdersData($id = null)
	{
		if($id) {
			$sql = "SELECT * FROM `orders` WHERE id = ?";
			$query = $this->db->query($sql, array($id));
			return $query->row_array();
		}

		$sql = "SELECT * FROM `orders` ORDER BY id DESC";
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

	public function getCustomerOrdersWithItems($customer_name = null, $customer_phone = null, $limit = 5)
	{
		if(!$customer_name) {
			return array();
		}

		$limit = (int) $limit;
		if($limit <= 0) {
			$limit = 5;
		}

		if($customer_phone !== null && $customer_phone !== '') {
			$sql = "SELECT * FROM `orders` WHERE customer_name = ? AND customer_phone = ? ORDER BY date_time DESC LIMIT " . $limit;
			$query = $this->db->query($sql, array($customer_name, $customer_phone));
		}
		else {
			$sql = "SELECT * FROM `orders` WHERE customer_name = ? ORDER BY date_time DESC LIMIT " . $limit;
			$query = $this->db->query($sql, array($customer_name));
		}

		$orders = $query->result_array();
		if(empty($orders)) {
			return array();
		}

		$order_ids = array();
		foreach($orders as $order) {
			$order_ids[] = (int) $order['id'];
		}

		$placeholders = implode(',', array_fill(0, count($order_ids), '?'));
		$item_sql = "SELECT oi.order_id, oi.product_id, oi.qty, oi.rate, oi.amount, p.name as product_name, p.sku as product_sku
			FROM `orders_item` oi
			LEFT JOIN `products` p ON p.id = oi.product_id
			WHERE oi.order_id IN (" . $placeholders . ")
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
				'product_id' => (int) $item['product_id'],
				'product_name' => $item['product_name'],
				'product_sku' => $item['product_sku'],
				'qty' => (float) $item['qty'],
				'rate' => (float) $item['rate'],
				'amount' => (float) $item['amount'],
			);
		}

		foreach($orders as $index => $order) {
			$order_id = (int) $order['id'];
			$orders[$index]['items'] = isset($items_by_order[$order_id]) ? $items_by_order[$order_id] : array();
		}

		return $orders;
	}

	// get the orders item data
	public function getOrdersItemData($order_id = null)
	{
		if(!$order_id) {
			return false;
		}

		$sql = "SELECT * FROM `orders_item` WHERE order_id = ?";
		$query = $this->db->query($sql, array($order_id));
		return $query->result_array();
	}

	public function create()
	{
		$this->last_error = '';
		// Set timezone to Philippines
		date_default_timezone_set('Asia/Manila');
		
		$user_id = $this->session->userdata('id');
		$bill_no_input = trim((string) $this->input->post('bill_no'));
		$bill_no = $bill_no_input;

		$requested_quantities = $this->buildRequestedProductQuantities(
			$this->input->post('product'),
			$this->input->post('qty')
		);

		if($requested_quantities === false) {
			return false;
		}

		$this->load->model('model_products');
		$this->db->trans_begin();

		if(!$this->lockOrderSlipCounterRow()) {
			$this->db->trans_rollback();
			return false;
		}

		if($bill_no === '') {
			$bill_no = $this->reserveNextOrderSlipNumber();
			if($bill_no === false) {
				$this->db->trans_rollback();
				return false;
			}
		}
		else if(!$this->isOrderSlipAvailable($bill_no)) {
			$this->last_error = 'Order slip number already exists. Please use a different number.';
			$this->db->trans_rollback();
			return false;
		}

		$locked_products = $this->getProductsByIdsForUpdate(array_keys($requested_quantities));
		if(!$this->validateStockAvailabilityFromLockedProducts($requested_quantities, $locked_products)) {
			$this->db->trans_rollback();
			return false;
		}

    	$data = array(
    		'bill_no' => $bill_no,
    		'customer_name' => $this->input->post('customer_name'),
    		'customer_address' => $this->input->post('customer_address'),
    		'customer_phone' => $this->input->post('customer_phone'),
    		'date_time' => time(),
    		'gross_amount' => $this->input->post('gross_amount_value'),
    		'service_charge_rate' => $this->input->post('service_charge_rate'),
    		'service_charge' => ($this->input->post('service_charge_value') > 0) ?$this->input->post('service_charge_value'):0,
    		'vat_charge_rate' => $this->input->post('vat_charge_rate'),
    		'vat_charge' => ($this->input->post('vat_charge_value') > 0) ? $this->input->post('vat_charge_value') : 0,
    		'net_amount' => $this->input->post('net_amount_value'),
    		'discount' => $this->input->post('discount'),
    		'paid_status' => 2,
    		'user_id' => $user_id
    	);

		$insert = $this->db->insert('orders', $data);
		$order_id = $this->db->insert_id();

		if(!$insert || !$order_id) {
			$this->db->trans_rollback();
			return false;
		}

		if($this->db->field_exists('order_slip_start', 'company')) {
			$current_bill = (int) $bill_no;
			if($current_bill > 0) {
				$this->db->query("UPDATE `company` SET order_slip_start = GREATEST(COALESCE(order_slip_start, 0), ?) WHERE id = 1", array($current_bill + 1));
			}
		}

		$count_product = count($this->input->post('product'));
    	for($x = 0; $x < $count_product; $x++) {
			$product_id = (int) $this->input->post('product')[$x];
			$order_qty = $this->normalizeStockNumber($this->input->post('qty')[$x]);
			if($product_id <= 0 || $order_qty <= 0) {
				continue;
			}

    		$items = array(
    			'order_id' => $order_id,
	    			'product_id' => $product_id,
	    			'qty' => $this->input->post('qty')[$x],
    			'rate' => $this->input->post('rate_value')[$x],
    			'amount' => $this->input->post('amount_value')[$x],
    		);

	    		if(!$this->db->insert('orders_item', $items)) {
	    			$this->db->trans_rollback();
	    			return false;
	    		}
    	}

		foreach($requested_quantities as $product_id => $order_qty) {
			if(!isset($locked_products[$product_id])) {
				$this->last_error = 'One of the selected products no longer exists.';
				$this->db->trans_rollback();
				return false;
			}

			$current_stock = $this->getProductStockValue($locked_products[$product_id]);
			$new_stock = max(0, $current_stock - $order_qty);
			$stock_update_data = $this->buildStockUpdateData($locked_products[$product_id], $new_stock);

			$this->db->where('id', $product_id);
			if(!$this->db->update('products', $stock_update_data)) {
				$this->db->trans_rollback();
				return false;
			}
		}

		if($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			return false;
		}

		$this->db->trans_commit();

		return ($order_id) ? $order_id : false;
	}

	public function countOrderItem($order_id)
	{
		if($order_id) {
			$sql = "SELECT * FROM `orders_item` WHERE order_id = ?";
			$query = $this->db->query($sql, array($order_id));
			return $query->num_rows();
		}
	}

	public function update($id)
	{
		if($id) {
			$this->last_error = '';
			$user_id = $this->session->userdata('id');
			// fetch the order data 
			$current_order = $this->getOrdersData($id);
			if(empty($current_order)) {
				$this->last_error = 'Order not found.';
				return false;
			}

			$bill_no = trim((string) $this->input->post('bill_no'));
			if(empty($bill_no)) {
				$bill_no = $current_order['bill_no'];
			}

			$data = array(
				'bill_no' => $bill_no,
				'customer_name' => $this->input->post('customer_name'),
	    		'customer_address' => $this->input->post('customer_address'),
	    		'customer_phone' => $this->input->post('customer_phone'),
	    		'gross_amount' => $this->input->post('gross_amount_value'),
	    		'service_charge_rate' => $this->input->post('service_charge_rate'),
	    		'service_charge' => ($this->input->post('service_charge_value') > 0) ? $this->input->post('service_charge_value'):0,
	    		'vat_charge_rate' => $this->input->post('vat_charge_rate'),
	    		'vat_charge' => ($this->input->post('vat_charge_value') > 0) ? $this->input->post('vat_charge_value') : 0,
	    		'net_amount' => $this->input->post('net_amount_value'),
	    		'discount' => $this->input->post('discount'),
	    		'paid_status' => $this->input->post('paid_status'),
	    		'user_id' => $user_id
	    	);

			$this->load->model('model_products');
			$get_order_item = $this->getOrdersItemData($id);
			$restored_quantities = array();
			foreach ($get_order_item as $k => $v) {
				$product_id = (int) $v['product_id'];
				if(!isset($restored_quantities[$product_id])) {
					$restored_quantities[$product_id] = 0;
				}
				$restored_quantities[$product_id] += $this->normalizeStockNumber($v['qty']);
			}

			$requested_quantities = $this->buildRequestedProductQuantities(
				$this->input->post('product'),
				$this->input->post('qty')
			);

			if($requested_quantities === false) {
				return false;
			}

			$this->db->trans_begin();

			if(!$this->lockOrderSlipCounterRow()) {
				$this->db->trans_rollback();
				return false;
			}

			if(!$this->isOrderSlipAvailable($bill_no, $id)) {
				$this->last_error = 'Order slip number already exists. Please use a different number.';
				$this->db->trans_rollback();
				return false;
			}

			$all_product_ids = array_unique(array_merge(array_keys($requested_quantities), array_keys($restored_quantities)));
			$locked_products = $this->getProductsByIdsForUpdate($all_product_ids);

			foreach($requested_quantities as $product_id => $requested_qty) {
				if(!isset($locked_products[$product_id])) {
					$this->last_error = 'One of the selected products no longer exists.';
					$this->db->trans_rollback();
					return false;
				}

				$available_qty = $this->getProductStockValue($locked_products[$product_id]);
				if(isset($restored_quantities[$product_id])) {
					$available_qty += $restored_quantities[$product_id];
				}

				if($requested_qty > $available_qty + 0.00001) {
					$product_name = !empty($locked_products[$product_id]['name']) ? $locked_products[$product_id]['name'] : ('Product #' . $product_id);
					$this->last_error = 'Insufficient stock for ' . $product_name . '. Available stock: ' . $this->formatStockNumber($available_qty) . ', requested: ' . $this->formatStockNumber($requested_qty) . '.';
					$this->db->trans_rollback();
					return false;
				}
			}

			$this->db->where('id', $id);
			$update = $this->db->update('orders', $data);
			if(!$update) {
				$this->db->trans_rollback();
				return false;
			}

			if($this->db->field_exists('order_slip_start', 'company')) {
				$current_bill = (int) $bill_no;
				if($current_bill > 0) {
					$this->db->query("UPDATE `company` SET order_slip_start = GREATEST(COALESCE(order_slip_start, 0), ?) WHERE id = 1", array($current_bill + 1));
				}
			}

			$working_stocks = array();
			foreach($locked_products as $product_id => $product_data) {
				$working_stocks[$product_id] = $this->getProductStockValue($product_data);
			}

			// restore product stock for old items before replacing them
			foreach ($get_order_item as $k => $v) {
				$product_id = (int) $v['product_id'];
				$product_qty = $this->normalizeStockNumber($v['qty']);
				if(!isset($working_stocks[$product_id])) {
					$working_stocks[$product_id] = 0;
				}
				$working_stocks[$product_id] += $product_qty;
			}

			// remove old order items
			$this->db->where('order_id', $id);
			if(!$this->db->delete('orders_item')) {
				$this->db->trans_rollback();
				return false;
			}

			// insert new items and deduct stock
			$count_product = count($this->input->post('product'));
	    	for($x = 0; $x < $count_product; $x++) {
				$product_id = (int) $this->input->post('product')[$x];
				$order_qty = $this->normalizeStockNumber($this->input->post('qty')[$x]);
				if($product_id <= 0 || $order_qty <= 0) {
					continue;
				}

	    		$items = array(
	    			'order_id' => $id,
	    			'product_id' => $product_id,
	    			'qty' => $this->input->post('qty')[$x],
	    			'rate' => $this->input->post('rate_value')[$x],
	    			'amount' => $this->input->post('amount_value')[$x],
	    		);
	    		if(!$this->db->insert('orders_item', $items)) {
	    			$this->db->trans_rollback();
	    			return false;
	    		}

	    		if(!isset($working_stocks[$product_id])) {
	    			$working_stocks[$product_id] = 0;
	    		}
	    		$working_stocks[$product_id] = max(0, $working_stocks[$product_id] - $order_qty);
	    	}

			foreach($working_stocks as $product_id => $stock_value) {
				if(!isset($locked_products[$product_id])) {
					continue;
				}

				$stock_update_data = $this->buildStockUpdateData($locked_products[$product_id], $stock_value);
				$this->db->where('id', (int) $product_id);
				if(!$this->db->update('products', $stock_update_data)) {
					$this->db->trans_rollback();
					return false;
				}
			}

			if($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				return false;
			}

			$this->db->trans_commit();

			return true;
		}
	}



	public function remove($id)
	{
		$this->last_error = '';
		if($id) {
			$this->db->trans_start();

			// restore product stock before deleting the order
			$this->load->model('model_products');
			$order_items = $this->getOrdersItemData($id);
			if(is_array($order_items)) {
				foreach($order_items as $item) {
					$product_data = $this->model_products->getProductData($item['product_id']);
					if(is_array($product_data)) {
						$restored_qty = $this->getProductStockValue($product_data) + $this->normalizeStockNumber($item['qty']);
						$this->model_products->update($this->buildStockUpdateData($product_data, $restored_qty), $item['product_id']);
					}
				}
			}

			$this->db->where('order_id', $id);
			$this->db->delete('orders_item');

			$this->db->where('id', $id);
			$this->db->delete('orders');

			$this->db->trans_complete();

			return ($this->db->trans_status() === FALSE) ? false : true;
		}
	}

	private function buildRequestedProductQuantities($product_ids, $quantities)
	{
		$product_ids = is_array($product_ids) ? $product_ids : array();
		$quantities = is_array($quantities) ? $quantities : array();
		$requested = array();

		foreach($product_ids as $index => $product_id) {
			$product_id = (int) $product_id;
			$qty = isset($quantities[$index]) ? $this->normalizeStockNumber($quantities[$index]) : 0;

			if($product_id <= 0) {
				continue;
			}

			if($qty <= 0) {
				$this->last_error = 'Order quantity must be greater than zero.';
				return false;
			}

			if(!isset($requested[$product_id])) {
				$requested[$product_id] = 0;
			}

			$requested[$product_id] += $qty;
		}

		return $requested;
	}

	private function validateStockAvailability($requested_quantities, $restored_quantities = array())
	{
		foreach($requested_quantities as $product_id => $requested_qty) {
			$product_data = $this->model_products->getProductData($product_id);
			if(empty($product_data)) {
				$this->last_error = 'One of the selected products no longer exists.';
				return false;
			}

			$available_qty = $this->getProductStockValue($product_data);
			if(isset($restored_quantities[$product_id])) {
				$available_qty += $restored_quantities[$product_id];
			}

			if($requested_qty > $available_qty + 0.00001) {
				$product_name = !empty($product_data['name']) ? $product_data['name'] : ('Product #' . $product_id);
				$this->last_error = 'Insufficient stock for ' . $product_name . '. Available stock: ' . $this->formatStockNumber($available_qty) . ', requested: ' . $this->formatStockNumber($requested_qty) . '.';
				return false;
			}
		}

		return true;
	}

	private function validateStockAvailabilityFromLockedProducts($requested_quantities, $locked_products)
	{
		foreach($requested_quantities as $product_id => $requested_qty) {
			if(!isset($locked_products[$product_id])) {
				$this->last_error = 'One of the selected products no longer exists.';
				return false;
			}

			$product_data = $locked_products[$product_id];
			$available_qty = $this->getProductStockValue($product_data);

			if($requested_qty > $available_qty + 0.00001) {
				$product_name = !empty($product_data['name']) ? $product_data['name'] : ('Product #' . $product_id);
				$this->last_error = 'Insufficient stock for ' . $product_name . '. Available stock: ' . $this->formatStockNumber($available_qty) . ', requested: ' . $this->formatStockNumber($requested_qty) . '.';
				return false;
			}
		}

		return true;
	}

	private function getProductsByIdsForUpdate($product_ids)
	{
		$product_ids = is_array($product_ids) ? $product_ids : array();
		$ids = array();

		foreach($product_ids as $product_id) {
			$product_id = (int) $product_id;
			if($product_id > 0) {
				$ids[$product_id] = $product_id;
			}
		}

		if(empty($ids)) {
			return array();
		}

		$ids = array_values($ids);
		$placeholders = implode(',', array_fill(0, count($ids), '?'));
		$sql = "SELECT * FROM `products` WHERE id IN (" . $placeholders . ") FOR UPDATE";
		$query = $this->db->query($sql, $ids);
		$rows = $query->result_array();

		$map = array();
		foreach($rows as $row) {
			$map[(int) $row['id']] = $row;
		}

		return $map;
	}

	private function isOrderSlipAvailable($bill_no, $exclude_order_id = null)
	{
		$bill_no = trim((string) $bill_no);
		if($bill_no === '') {
			return false;
		}

		$sql = "SELECT id FROM `orders` WHERE bill_no = ?";
		$params = array($bill_no);

		if($exclude_order_id !== null) {
			$sql .= " AND id != ?";
			$params[] = (int) $exclude_order_id;
		}

		$sql .= " LIMIT 1";
		$query = $this->db->query($sql, $params);
		return $query->num_rows() === 0;
	}

	private function reserveNextOrderSlipNumber()
	{
		$base_slip = 25000;

		if($this->db->field_exists('order_slip_start', 'company')) {
			$query = $this->db->query("SELECT order_slip_start FROM `company` WHERE id = 1 FOR UPDATE");
			$row = $query->row_array();
			$next_slip = isset($row['order_slip_start']) && (int) $row['order_slip_start'] > 0 ? (int) $row['order_slip_start'] : $base_slip;

			$attempts = 0;
			while($attempts < 1000 && !$this->isOrderSlipAvailable((string) $next_slip)) {
				$next_slip++;
				$attempts++;
			}

			if($attempts >= 1000) {
				$this->last_error = 'Unable to generate a unique order slip number. Please try again.';
				return false;
			}

			$this->db->where('id', 1);
			if(!$this->db->update('company', array('order_slip_start' => $next_slip + 1))) {
				$this->last_error = 'Unable to reserve the next order slip number. Please try again.';
				return false;
			}

			return (string) $next_slip;
		}

		// Fallback when configuration column is unavailable.
		$next_slip = (int) $this->getNextOrderSlipNumber();
		if($next_slip <= 0) {
			$next_slip = $base_slip;
		}

		$attempts = 0;
		while($attempts < 1000 && !$this->isOrderSlipAvailable((string) $next_slip)) {
			$next_slip++;
			$attempts++;
		}

		if($attempts >= 1000) {
			$this->last_error = 'Unable to generate a unique order slip number. Please try again.';
			return false;
		}

		return (string) $next_slip;
	}

	private function lockOrderSlipCounterRow()
	{
		if(!$this->db->field_exists('order_slip_start', 'company')) {
			return true;
		}

		$query = $this->db->query("SELECT id FROM `company` WHERE id = 1 FOR UPDATE");
		if($query === false) {
			$this->last_error = 'Unable to lock order slip counter. Please try again.';
			return false;
		}

		return true;
	}

	private function getProductStockValue($product_data)
	{
		if(isset($product_data['balance']) && $product_data['balance'] !== null && $product_data['balance'] !== '') {
			return $this->normalizeStockNumber($product_data['balance']);
		}

		if(isset($product_data['qty'])) {
			return $this->normalizeStockNumber($product_data['qty']);
		}

		return 0;
	}

	private function buildStockUpdateData($product_data, $stock_value)
	{
		$formatted = number_format(max(0, $stock_value), 2, '.', '');
		$update_data = array(
			'qty' => $formatted,
		);

		if(array_key_exists('balance', $product_data)) {
			$update_data['balance'] = $formatted;
		}

		return $update_data;
	}

	private function normalizeStockNumber($value)
	{
		$value = preg_replace('/[^0-9.\-]/', '', trim((string) $value));
		if($value === '' || $value === '-' || !is_numeric($value)) {
			return 0;
		}

		return (float) $value;
	}

	private function formatStockNumber($value)
	{
		$formatted = number_format((float) $value, 2, '.', '');
		$formatted = rtrim(rtrim($formatted, '0'), '.');
		return $formatted === '' ? '0' : $formatted;
	}

	public function getNextOrderSlipNumber()
	{
		$base_slip = 25000;
		$configured_next = 0;

		if($this->db->field_exists('order_slip_start', 'company')) {
			$company_query = $this->db->query("SELECT order_slip_start FROM `company` WHERE id = 1 LIMIT 1");
			$company_row = $company_query->row_array();
			if(isset($company_row['order_slip_start']) && (int)$company_row['order_slip_start'] > 0) {
				$configured_next = (int) $company_row['order_slip_start'];
			}
		}

		// Also check the latest numeric order slip so we never suggest a number already used.
		$sql = "SELECT bill_no FROM orders WHERE bill_no REGEXP '^[0-9]+$' ORDER BY id DESC LIMIT 1";
		$query = $this->db->query($sql);
		$row = $query->row_array();
		$latest_slip = isset($row['bill_no']) ? (int)$row['bill_no'] : 0;
		$from_latest = $latest_slip > 0 ? $latest_slip + 1 : 0;

		// Use the highest value of both sources so display matches what reserveNextOrderSlipNumber() will assign.
		$next = max($configured_next, $from_latest, $base_slip);

		return (string) $next;
	}

	public function countTotalPaidOrders()
	{
		$sql = "SELECT * FROM `orders` WHERE paid_status = ?";
		$query = $this->db->query($sql, array(1));
		return $query->num_rows();
	}

	public function getBriefSalesReport($year = null, $month = null)
	{
		$now = time();
		if(!$year) {
			$year = date('Y', $now);
		}
		if(!$month) {
			$month = date('m', $now);
		}

		$year = (string) ((int) $year);
		$month = str_pad((string) ((int) $month), 2, '0', STR_PAD_LEFT);
		$today = date('Y-m-d', $now);

		$sql = "SELECT
			COALESCE(SUM(CASE WHEN paid_status = 1 AND FROM_UNIXTIME(date_time, '%Y-%m-%d') = ? THEN net_amount ELSE 0 END), 0) AS paid_sales_today,
			COALESCE(SUM(CASE WHEN paid_status = 1 AND FROM_UNIXTIME(date_time, '%Y') = ? AND FROM_UNIXTIME(date_time, '%m') = ? THEN net_amount ELSE 0 END), 0) AS paid_sales_month,
			SUM(CASE WHEN paid_status = 1 AND FROM_UNIXTIME(date_time, '%Y') = ? AND FROM_UNIXTIME(date_time, '%m') = ? THEN 1 ELSE 0 END) AS paid_orders_month,
			SUM(CASE WHEN paid_status != 1 AND FROM_UNIXTIME(date_time, '%Y') = ? AND FROM_UNIXTIME(date_time, '%m') = ? THEN 1 ELSE 0 END) AS unpaid_orders_month
		FROM `orders`";

		$query = $this->db->query($sql, array($today, $year, $month, $year, $month, $year, $month));
		$result = $query->row_array();

		if(!is_array($result)) {
			return array(
				'paid_sales_today' => 0,
				'paid_sales_month' => 0,
				'paid_orders_month' => 0,
				'unpaid_orders_month' => 0,
			);
		}

		return $result;
	}

	public function getUniqueCustomers()
	{
		$sql = "SELECT DISTINCT customer_name, customer_phone, customer_address FROM `orders` ORDER BY customer_name ASC";
		$query = $this->db->query($sql);
		return $query->result_array();
	}

}