<?php 

class Model_products extends CI_Model
{
	public function __construct()
	{
		parent::__construct();
	}

	/* get the brand data */
	public function getProductData($id = null)
	{
		if($id) {
			$sql = "SELECT * FROM `products` where id = ?";
			$query = $this->db->query($sql, array($id));
			return $query->row_array();
		}

		$sql = "SELECT * FROM `products` ORDER BY id DESC";
		$query = $this->db->query($sql);
		return $query->result_array();
	}

	public function getActiveProductData()
	{
		$sql = "SELECT * FROM `products` WHERE availability = ? ORDER BY id DESC";
		$query = $this->db->query($sql, array(1));
		return $query->result_array();
	}

	public function getOrderableProductData()
	{
		$products = $this->getActiveProductData();
		$orderable = array();

		foreach($products as $product) {
			$stock_value = 0;
			if(isset($product['balance']) && $product['balance'] !== null && $product['balance'] !== '') {
				$stock_value = (float) preg_replace('/[^0-9.\-]/', '', (string) $product['balance']);
			}
			else if(isset($product['qty'])) {
				$stock_value = (float) preg_replace('/[^0-9.\-]/', '', (string) $product['qty']);
			}

			if($stock_value > 0) {
				$orderable[] = $product;
			}
		}

		return $orderable;
	}

	public function searchProductsByName($keyword, $limit = 8)
	{
		$keyword = trim((string) $keyword);
		if($keyword === '') {
			return array();
		}

		$limit = (int) $limit;
		if($limit <= 0 || $limit > 20) {
			$limit = 8;
		}

		$this->db->select('id, name, sku, qty, availability');
		$this->db->from('products');
		$this->db->like('name', $keyword);
		$this->db->order_by('name', 'ASC');
		$this->db->limit($limit);
		$query = $this->db->get();

		return $query->result_array();
	}

	public function getInventoryReportData()
	{
		$sql = "SELECT p.*, s.name AS supplier_name
			FROM `products` p
			LEFT JOIN `stores` s ON s.id = p.store_id
			ORDER BY p.name ASC, p.id DESC";
		$query = $this->db->query($sql);
		return $query->result_array();
	}

	public function create($data)
	{
		if($data) {
			$insert = $this->db->insert('products', $data);
			return ($insert == true) ? true : false;
		}
	}

	public function update($data, $id)
	{
		if($data && $id) {
			$this->db->where('id', $id);
			$update = $this->db->update('products', $data);
			return ($update == true) ? true : false;
		}
	}

	public function remove($id)
	{
		if($id) {
			$this->db->where('id', $id);
			$delete = $this->db->delete('products');
			return ($delete == true) ? true : false;
		}
	}

	public function countTotalProducts()
	{
		$sql = "SELECT * FROM `products`";
		$query = $this->db->query($sql);
		return $query->num_rows();
	}

	public function getStockStatusSummary($low_threshold = 10, $high_threshold = 50)
	{
		$low_threshold = (int) $low_threshold;
		$high_threshold = (int) $high_threshold;

		if($low_threshold < 0) {
			$low_threshold = 0;
		}

		if($high_threshold <= $low_threshold) {
			$high_threshold = $low_threshold + 1;
		}

		$sql = "SELECT
			COUNT(*) AS total_products,
			SUM(CASE WHEN qty <= ? THEN 1 ELSE 0 END) AS low_stock_count,
			SUM(CASE WHEN qty >= ? THEN 1 ELSE 0 END) AS high_stock_count,
			SUM(CASE WHEN qty > ? AND qty < ? THEN 1 ELSE 0 END) AS normal_stock_count
		FROM `products`";
		$query = $this->db->query($sql, array($low_threshold, $high_threshold, $low_threshold, $high_threshold));
		$result = $query->row_array();

		if(!is_array($result)) {
			return array(
				'total_products' => 0,
				'low_stock_count' => 0,
				'high_stock_count' => 0,
				'normal_stock_count' => 0,
			);
		}

		return $result;
	}

	public function getLowStockProducts($limit = 5, $low_threshold = 10)
	{
		$limit = (int) $limit;
		$low_threshold = (int) $low_threshold;

		if($limit <= 0) {
			$limit = 5;
		}

		$sql = "SELECT id, name, sku, qty
			FROM `products`
			WHERE qty <= ?
			ORDER BY qty ASC, name ASC
			LIMIT ".$limit;
		$query = $this->db->query($sql, array($low_threshold));
		return $query->result_array();
	}

	public function getHighStockProducts($limit = 5, $high_threshold = 50)
	{
		$limit = (int) $limit;
		$high_threshold = (int) $high_threshold;

		if($limit <= 0) {
			$limit = 5;
		}

		$sql = "SELECT id, name, sku, qty
			FROM `products`
			WHERE qty >= ?
			ORDER BY qty DESC, name ASC
			LIMIT ".$limit;
		$query = $this->db->query($sql, array($high_threshold));
		return $query->result_array();
	}

	public function getProductBySku($sku)
	{
		if($sku) {
			$sql = "SELECT * FROM `products` WHERE sku = ?";
			$query = $this->db->query($sql, array($sku));
			return $query->row_array();
		}
		return false;
	}

}